<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JabatanController extends Controller
{
    /**
     * Menampilkan daftar jabatan dengan pagination dan pencarian.
     */
    public function index(Request $request)
    {
        $query = Jabatan::query();

        // Fitur Pencarian
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where('nama', 'LIKE', "%{$search}%");
        }

        // Sorting berdasarkan nama
        $query->orderBy('nama', 'asc');

        $data = $query->paginate(10);
        return response()->json($data);
    }

    /**
     * Menyimpan jabatan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:jabatans,nama',
            'status' => 'required|boolean',
        ]);

        // Buat slug otomatis dari nama
        $data = $request->all();
        $data['slug'] = Str::slug($request->nama);

        $jabatan = Jabatan::create($data);

        return response()->json([
            'message' => 'Jabatan berhasil ditambahkan',
            'data' => $jabatan
        ], 201);
    }

    /**
     * Menampilkan detail jabatan.
     */
    public function show($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        return response()->json($jabatan);
    }

    /**
     * Mengupdate jabatan.
     */
    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255|unique:jabatans,nama,' . $jabatan->id,
            'status' => 'required|boolean',
        ]);

        $data = $request->all();
        // Update slug jika nama berubah
        if ($request->nama !== $jabatan->nama) {
            $data['slug'] = Str::slug($request->nama);
        }

        $jabatan->update($data);

        return response()->json([
            'message' => 'Jabatan berhasil diperbarui',
            'data' => $jabatan
        ]);
    }

    /**
     * Menghapus jabatan.
     */
    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();

        return response()->json([
            'message' => 'Jabatan berhasil dihapus'
        ]);
    }
}