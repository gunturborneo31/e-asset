<?php

namespace App\Http\Controllers\Api;
// ... (imports tetap sama) ...
use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BarangController extends Controller
{
    /**
     * Menampilkan daftar aset dengan pagination dan search.
     */
    public function index(Request $request)
    {
// ... (kode query tetap sama) ...
        $query = Barang::with(['kodeAsset:id,kode,nama', 'pembuat:id,nama']);

        if ($q = $request->input('q')) {
            $query->where(function($sub) use ($q) {
               $sub->where('nama', 'like', "%{$q}%")
                   ->orWhere('kode_barang', 'like', "%{$q}%");
            });
        }

        $data = $query->latest()->paginate($request->input('per_page', 10));

        // Tambahkan foto_url dan qr_url
        $data->getCollection()->transform(function ($barang) {
            $barang->foto_url = $barang->foto ? asset('storage/' . $barang->foto) : null;
            
            // PERBAIKAN: Menghapus huruf 'G' yang nyasar
            $barang->qr_url = $barang->qr_image_path ? asset('storage/' . $barang->qr_image_path) : null;
            
            return $barang;
        });

        return response()->json($data);
    }

    /**
     * Menyimpan aset baru.
     */
// ... (method store, show, update, destroy, getAvailableList tetap sama) ...
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode_barang' => 'nullable|string',
            'merek' => 'nullable|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'kondisi' => 'nullable|in:baik,kurang_baik,rusak_berat',
            'spesifikasi' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'nullable|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except('foto');
        
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aset_images', 'public');
        }

        $data['kode_barang'] = $request->filled('kode_barang') ? $request->kode_barang : null;
        $data['slug'] = Str::slug($request->nama . '-' . Str::random(6));
        $data['created_by'] = auth()->id();

        $barang = Barang::create($data);

        // Generate QR Code
        try {
            $scanUrl = url("/scan/{$barang->id}");
            $qrFilename = "qr-{$barang->id}.svg";
            $qrPubPath = public_path('storage/qr'); 
            if (!file_exists($qrPubPath)) {
                mkdir($qrPubPath, 0777, true);
            }
            $fullPath = $qrPubPath . '/' . $qrFilename;

            QrCode::format('svg')
                  ->size(300)
                  ->margin(1)
                  ->generate($scanUrl, $fullPath);

            if (file_exists($fullPath)) {
                $barang->update([
                    'qr' => $scanUrl,
                    'qr_image_path' => 'qr/' . $qrFilename
                ]);
            }
        } catch (\Exception $e) {
            \Log::error("GAGAL GENERATE QR Barang {$barang->id}: " . $e->getMessage());
        }

        $barang->refresh();
        return response()->json(['message' => 'Aset berhasil ditambahkan', 'data' => $barang], 201);
    }

    /**
     * Menampilkan detail aset (untuk form Edit).
     */
    public function show($id)
    {
        $barang = Barang::with('kodeAsset')->findOrFail($id);
        $barangArray = $barang->toArray();
        $barangArray['foto_url'] = $barang->foto ? asset('storage/' . $barang->foto) : null;

        return response()->json(['data' => $barangArray]);
    }

    /**
     * Mengupdate data aset.
     */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $request->validate([
            'nama' => 'required|string|max:255',
            'merek' => 'nullable|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'kondisi' => 'nullable|in:baik,kurang_baik,rusak_berat',
            'spesifikasi' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except(['kode_barang', 'slug', 'foto', '_method']); 

        if ($request->hasFile('foto')) {
            if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
                Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('aset_images', 'public');
        }

        $barang->update($data);
        return response()->json(['message' => 'Aset berhasil diperbarui', 'data' => $barang]);
    }

    /**
     * Menghapus aset.
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        
        if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
            Storage::disk('public')->delete($barang->foto);
        }
        if ($barang->qr_image_path && Storage::disk('public')->exists($barang->qr_image_path)) {
             Storage::disk('public')->delete($barang->qr_image_path);
        }
        
        $barang->delete();
        return response()->json(['message' => 'Aset berhasil dihapus']);
    }

    /**
     * [BARU] Mengambil daftar barang yang tersedia untuk form disposisi.
     */
    public function getAvailableList()
    {
        $q = request()->input('q');

        $barangs = Barang::where('status', 'tersedia')
                         ->where('is_pinjam', 0)
                         ->when($q, function ($query) use ($q) {
                             $query->where(function ($sub) use ($q) {
                                 $sub->where('nama', 'like', "%{$q}%")
                                     ->orWhere('kode_barang', 'like', "%{$q}%");
                             });
                         })
                         ->orderBy('nama', 'asc')
                         ->limit(50)
                         ->get(['id', 'nama', 'kode_barang']);
        
        $formatted = $barangs->map(function($barang) {
            return [
                'value' => $barang->id,
                'label' => "[{$barang->kode_barang}] - {$barang->nama}"
            ];
        });

        return response()->json($formatted);
    }
}