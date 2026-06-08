<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KodeAsset;
use Illuminate\Http\Request;

class KodeAssetController extends Controller
{
    /**
     * Mendapatkan daftar kode aset berdasarkan level untuk dropdown.
     */
 public function getByLevel(Request $request)
    {
        $tipe = $request->query('tipe');
        if (!$tipe) return response()->json([]);

        // Ambil semua data untuk level tersebut, urutkan
        $data = KodeAsset::where('tipe', $tipe)
                         ->orderBy('kode', 'asc')
                         ->get(['kode', 'nama']); // Hanya butuh kode dan nama

        // Format untuk @vueform/multiselect
        return response()->json($data->map(function($item) {
            return [
                'value' => $item->kode,
                'label' => "{$item->nama} ({$item->kode})"
            ];
        }));
    }
    // ... (Sisanya: index, store, show, update, destroy biarkan seperti sebelumnya)
    public function index(Request $request)
    {
        $query = KodeAsset::query();
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('kode', 'LIKE', "%{$search}%")
                  ->orWhere('nama', 'LIKE', "%{$search}%");
            });
        }
        if ($request->has('tipe') && !empty($request->tipe)) {
             $query->where('tipe', $request->tipe);
        }
        $query->orderBy('tipe')->orderBy('kode');
        return response()->json($query->paginate(10));
    }

    // ... (Method store, show, update, destroy tetap sama seperti sebelumnya)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe' => 'required|string',
            'kode' => 'required|string',
            'nama' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);
        $kodeAsset = KodeAsset::create($validated);
        return response()->json(['message' => 'Berhasil ditambahkan', 'data' => $kodeAsset], 201);
    }

    public function show($id)
    {
        return KodeAsset::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $kodeAsset = KodeAsset::findOrFail($id);
        $validated = $request->validate([
            'tipe' => 'required|string',
            'kode' => 'required|string',
            'nama' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);
        $kodeAsset->update($validated);
        return response()->json(['message' => 'Berhasil diperbarui', 'data' => $kodeAsset]);
    }

    public function destroy($id)
    {
        KodeAsset::findOrFail($id)->delete();
        return response()->json(['message' => 'Berhasil dihapus']);
    }
}