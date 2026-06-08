<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanAsset;
use App\Models\PeminjamanLog; // Pastikan import ini ada
use App\Models\Barang;
use App\Models\User; // Pastikan import ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PeminjamanAssetController extends Controller
{
    /**
     * Helper privat untuk menambah log
     */
    private function addLog($peminjamanId, $userId, $action, $notes = null)
    {
        PeminjamanLog::create([
            'peminjaman_asset_id' => $peminjamanId,
            'user_id' => $userId,
            'action' => $action,
            'notes' => $notes,
        ]);
    }

    /**
     * Menampilkan daftar peminjaman (Index)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = PeminjamanAsset::with([
            'barang:id,nama,kode_barang,qr_image_path', 
            'pegawai:id,nama,username',
            'disposisiOleh:id,nama'
        ])->latest();

        if (!($user->role === 'superadmin' || $user->role === 'kepala_bidang')) {
            $query->where('pegawai_id', $user->id);
        }

        if ($q = $request->input('q')) {
            $query->whereHas('barang', function($sq) use ($q) {
                $sq->where('nama', 'like', "%{$q}%")
                   ->orWhere('kode_barang', 'like', "%{$q}%");
            });
        }
        
        $data = $query->paginate($request->input('per_page', 10));
        
        $data->getCollection()->transform(function ($item) {
            $item->pakta_url = $item->foto ? asset('storage/' . $item->foto) : null;
            $item->qr_url = $item->barang && $item->barang->qr_image_path ? 
                            asset('storage/' . $item->barang->qr_image_path) : 
                            null;
            return $item;
        });
        
        return response()->json($data);
    }

    /**
     * [ADMIN] Menyimpan disposisi aset baru (Store)
     */
    public function store(Request $request)
    {
        $barangIds = $request->input('barang_ids', []);
        if (empty($barangIds) && $request->filled('barang_id')) {
            $barangIds = [$request->input('barang_id')];
        }
        $request->merge(['barang_ids' => $barangIds]);

        $request->validate([
            'barang_ids' => 'required|array|min:1',
            'barang_ids.*' => 'required|uuid|exists:barangs,id',
            'pegawai_id' => 'required|uuid|exists:users,id',
            'tgl_pinjam' => 'nullable|date',
            'tgl_kembali' => 'nullable|date|after_or_equal:tgl_pinjam',
            'auto_approve' => 'nullable|boolean',
        ]);

        $pegawai = User::findOrFail($request->pegawai_id);
        $createdCount = 0;
        $isAutoApprove = (bool) $request->boolean('auto_approve');

        DB::transaction(function () use ($barangIds, $request, $pegawai, $isAutoApprove, &$createdCount) {
            $barangs = Barang::whereIn('id', $barangIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $notFoundIds = collect($barangIds)->filter(fn ($id) => !$barangs->has($id))->values();
            if ($notFoundIds->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'barang_ids' => ['Beberapa aset tidak ditemukan. Silakan muat ulang daftar aset.'],
                ]);
            }

            $unavailable = $barangs
                ->filter(fn ($barang) => $barang->status !== 'tersedia' || (bool) $barang->is_pinjam)
                ->map(fn ($barang) => $barang->nama)
                ->values();

            if ($unavailable->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'barang_ids' => ['Aset berikut sedang didisposisikan/dipinjam dan belum dikembalikan: ' . $unavailable->join(', ')],
                ]);
            }

            foreach ($barangIds as $barangId) {
                $peminjaman = PeminjamanAsset::create([
                    'kode_pinjam' => 'PMJ-' . strtoupper(Str::random(8)),
                    'barang_id' => $barangId,
                    'pegawai_id' => $request->pegawai_id,
                    'disposisi_by' => Auth::id(),
                    'tgl_pinjam' => $request->tgl_pinjam ?? now(),
                    'tgl_kembali' => $request->tgl_kembali,
                    'status' => $isAutoApprove ? 'disetujui' : 'pending',
                    'is_pinjam' => 1,
                ]);

                $barangs[$barangId]->update([
                    'status' => 'dipinjam',
                    'is_pinjam' => 1,
                    'tgl_pinjam' => $peminjaman->tgl_pinjam,
                ]);

                $this->addLog(
                    $peminjaman->id,
                    Auth::id(),
                    'DISPOSISI',
                    $isAutoApprove
                        ? "Aset didisposisikan dan langsung disetujui untuk {$pegawai->nama}"
                        : "Aset didisposisikan ke {$pegawai->nama}"
                );

                if ($isAutoApprove) {
                    $this->addLog($peminjaman->id, Auth::id(), 'SETUJU', 'Disetujui langsung saat disposisi.');
                }
                $createdCount++;
            }
        });

        return response()->json(['message' => "{$createdCount} aset berhasil didisposisikan."], 201);
    }

    /**
     * [USER] Mengupload Pakta Integritas
     */
    public function uploadPakta(Request $request, $id)
    {
        $user = Auth::user();
        $isAdminOrSuper = in_array($user->role, ['superadmin', 'kepala_bidang']);

        $query = PeminjamanAsset::where('id', $id);
        if (!$isAdminOrSuper) {
            $query->where('pegawai_id', $user->id);
        }

        $peminjaman = $query->firstOrFail();
            
        if ($peminjaman->status !== 'pending') {
             return response()->json(['message' => 'Aksi tidak diizinkan.'], 403);
        }

        $request->validate(['pakta_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120']);

        if ($peminjaman->foto && Storage::disk('public')->exists($peminjaman->foto)) {
            Storage::disk('public')->delete($peminjaman->foto);
        }

        $path = $request->file('pakta_file')->store('pakta_integritas', 'public');
        
        $peminjaman->update([
            'foto' => $path, 
            'agreement_signed_at' => now(),
            'notes' => null, 
        ]);

        // LOGGING
        $this->addLog(
            $peminjaman->id,
            Auth::id(),
            'UPLOAD_PAKTA',
            $isAdminOrSuper
                ? 'Admin mengunggah ulang hasil scan Pakta Integritas.'
                : 'Pegawai mengunggah Pakta Integritas.'
        );

        return response()->json(['message' => 'Pakta Integritas berhasil diunggah.']);
    }

    /**
     * [ADMIN] Menyetujui Pakta Integritas
     */
    public function approvePakta($id)
    {
        $peminjaman = PeminjamanAsset::findOrFail($id);
        
        if (!$peminjaman->foto) {
            return response()->json(['message' => 'Pegawai belum mengunggah Pakta Integritas.'], 422);
        }

        $peminjaman->update(['status' => 'disetujui', 'notes' => null]);
        Barang::where('id', $peminjaman->barang_id)->update(['status' => 'dipinjam']);

        // LOGGING
        $this->addLog($peminjaman->id, Auth::id(), 'SETUJU', "Pakta Integritas disetujui oleh Admin.");

        return response()->json(['message' => 'Pemanfaatan aset telah disetujui.']);
    }

    /**
     * [ADMIN] Menolak / Meminta Upload Ulang Pakta
     */
    public function rejectPakta(Request $request, $id)
    {
        $peminjaman = PeminjamanAsset::findOrFail($id);
        $request->validate(['notes' => 'required|string|max:255']);
        $oldPakta = $peminjaman->foto;

        $peminjaman->update([
            'foto' => null,
            'agreement_signed_at' => null,
            'notes' => $request->notes,
            'status' => 'pending', 
        ]);

        if ($oldPakta && Storage::disk('public')->exists($oldPakta)) {
            Storage::disk('public')->delete($oldPakta);
        }

        // LOGGING
        $this->addLog($peminjaman->id, Auth::id(), 'TOLAK', "Pakta ditolak. Catatan: " . $request->notes);

        return response()->json(['message' => 'Catatan penolakan telah dikirim.']);
    }

    /**
     * [ADMIN] Mengubah data disposisi saat status masih waiting.
     */
    public function updateWaiting(Request $request, $id)
    {
        $peminjaman = PeminjamanAsset::findOrFail($id);

        if ($peminjaman->status !== 'pending' || $peminjaman->foto || $peminjaman->notes) {
            return response()->json(['message' => 'Hanya data dengan status Waiting yang dapat diubah.'], 422);
        }

        $request->validate([
            'pegawai_id' => 'required|uuid|exists:users,id',
            'tgl_pinjam' => 'nullable|date',
            'tgl_kembali' => 'nullable|date|after_or_equal:tgl_pinjam',
        ]);

        $peminjaman->update([
            'pegawai_id' => $request->pegawai_id,
            'tgl_pinjam' => $request->tgl_pinjam ?? $peminjaman->tgl_pinjam ?? now(),
            'tgl_kembali' => $request->tgl_kembali,
        ]);

        $pegawai = User::find($request->pegawai_id);
        $this->addLog($peminjaman->id, Auth::id(), 'EDIT_WAITING', "Data disposisi waiting diubah. Penerima: {$pegawai->nama}");

        return response()->json(['message' => 'Data disposisi waiting berhasil diperbarui.']);
    }

    /**
     * [ADMIN] Membatalkan disposisi saat status masih waiting.
     */
    public function cancelWaiting($id)
    {
        $peminjaman = PeminjamanAsset::findOrFail($id);

        if ($peminjaman->status !== 'pending' || $peminjaman->foto || $peminjaman->notes) {
            return response()->json(['message' => 'Hanya data dengan status Waiting yang dapat dibatalkan.'], 422);
        }

        Barang::where('id', $peminjaman->barang_id)->update([
            'status' => 'tersedia',
            'is_pinjam' => 0,
            'tgl_pinjam' => null,
            'tgl_kembali' => null,
        ]);

        $peminjaman->delete();

        return response()->json(['message' => 'Disposisi waiting berhasil dibatalkan dan dihapus.']);
    }

    /**
     * [ADMIN] Menarik kembali aset yang sudah disetujui
     */
    public function tarikAset($id)
    {
        $peminjaman = PeminjamanAsset::findOrFail($id);

        if ($peminjaman->status !== 'disetujui') {
            return response()->json(['message' => 'Aset ini tidak dalam status disetujui.'], 422);
        }

        $peminjaman->update([
            'status' => 'dikembalikan',
            'is_pinjam' => 0,
            'tgl_kembali' => now(),
            'notes' => ($peminjaman->notes ? $peminjaman->notes . ' | ' : '') . 'Aset ditarik oleh admin.',
        ]);

        Barang::where('id', $peminjaman->barang_id)->update([
            'status' => 'tersedia',
            'is_pinjam' => 0,
            'tgl_pinjam' => null,
            'tgl_kembali' => null,
        ]);
        
        $this->addLog($peminjaman->id, Auth::id(), 'TARIK', "Aset ditarik kembali oleh Admin.");

        return response()->json(['message' => 'Aset berhasil ditarik dan dikembalikan ke stok.']);
    }

    /**
     * [ADMIN] Mengambil LOG berdasarkan ID Peminjaman.
     */
    public function getHistory($id) // $id di sini adalah peminjaman_asset_id
    {
        $logs = PeminjamanLog::with('user:id,nama')
            ->where('peminjaman_asset_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();
            
        return response()->json($logs);
    }
}