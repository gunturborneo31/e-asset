<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan ini ada
use App\Models\Jabatan; // Pastikan ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user dengan pagination, pencarian, dan relasi jabatan.
     */
    public function index(Request $request)
    {
        // Eager load relasi 'jabatan' agar efisien
        $query = User::with('jabatan');

        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasarkan role jika diperlukan
        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        $query->orderBy('nama', 'asc');

        return response()->json($query->paginate(10));
    }

/**
     * [BARU] Mengambil daftar user (non-superadmin) untuk form disposisi.
     */
    public function getPegawaiList()
    {
        $users = User::where('role', '!=', 'superadmin')
                     ->orderBy('nama', 'asc')
                     ->get(['id', 'nama', 'username']);

        $formatted = $users->map(function($user) {
            return [
                'value' => $user->id,
                'label' => "{$user->nama} ({$user->username})"
            ];
        });

        return response()->json($formatted);
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,kepala_bidang,pegawai',
            'jabatan_id' => 'nullable|exists:jabatans,id',
            'bidang' => 'nullable|string|max:255',
            'pangkat_golongan' => 'nullable|string|max:255',
            'status' => 'boolean',
        ]);

        $data = $request->all();
        // Hash password sebelum disimpan
        $data['password'] = Hash::make($request->password);

        $user = User::create($data);

        return response()->json([
            'message' => 'User berhasil ditambahkan',
            'data' => $user
        ], 201);
    }

    /**
     * Menampilkan detail user.
     */
    public function show($id)
    {
        $user = User::with('jabatan')->findOrFail($id);
        return response()->json($user);
    }

    /**
     * Mengupdate user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            // Ignore unique validation untuk user ini sendiri
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6', // Password opsional saat update
            'role' => 'required|in:superadmin,kepala_bidang,pegawai',
            'jabatan_id' => 'nullable|exists:jabatans,id',
            'bidang' => 'nullable|string|max:255',
            'pangkat_golongan' => 'nullable|string|max:255',
            'status' => 'boolean',
        ]);

        $data = $request->except('password'); // Jangan ambil password dulu

        // Jika password diisi, baru kita hash dan masukkan ke data yang akan diupdate
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'message' => 'User berhasil diperbarui',
            'data' => $user
        ]);
    }

    /**
     * Menghapus user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Cegah menghapus diri sendiri agar tidak terkunci
        if (auth()->id() === $user->id) {
            return response()->json(['message' => 'Tidak dapat menghapus akun sendiri.'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus']);
    }

}