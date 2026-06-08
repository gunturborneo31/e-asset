<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class PublicBarangController extends Controller
{
    public function show($id)
    {
        // Cari barang, jika tidak ketemu otomatis return 404
        $barang = Barang::with(['kodeAsset', 'pembuat.jabatan'])->findOrFail($id);

        $data = $barang->toArray();
        
        // Siapkan URL Foto yang bisa diakses publik
        $data['foto_url'] = $barang->foto ? asset('storage/' . $barang->foto) : null;
        
        // Format nama penanggung jawab agar rapi (Nama + Jabatan jika ada)
        $penanggungJawab = 'Sistem / Administrator';
        if ($barang->pembuat) {
             $penanggungJawab = $barang->pembuat->nama;
             if ($barang->pembuat->jabatan) {
                 $penanggungJawab .= ' (' . $barang->pembuat->jabatan->nama . ')';
             }
        }
        $data['penanggung_jawab'] = $penanggungJawab;

        return response()->json(['data' => $data]);
    }
}