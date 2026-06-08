<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Coba autentikasi menggunakan Auth facade Laravel
        if (!Auth::attempt($request->only('username', 'password'))) {
            return response()->json([
                'message' => 'Username atau password salah.'
            ], 401);
        }

        // 3. Jika berhasil, ambil user dari database
        $user = User::where('username', $request->username)->firstOrFail();

        // 4. Cek status user (opsional, jika ada fitur nonaktifkan user)
        if ($user->status == 0) {
             Auth::logout();
             return response()->json(['message' => 'Akun Anda dinonaktifkan.'], 403);
        }

        // 5. Buat token baru (hapus token lama jika ingin single device login, opsional)
        // $user->tokens()->delete(); 
        $token = $user->createToken('auth_token')->plainTextToken;

        // 6. Kembalikan respons JSON berisi token dan data user
        return response()->json([
            'message' => 'Login berhasil, selamat datang!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan saat ini
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Berhasil logout.'
        ]);
    }

    /**
     * Get authenticated user.
     */
    public function me(Request $request)
    {
        // Mengembalikan data user yang sedang login beserta relasi jabatannya
        return $request->user()->load('jabatan');
    }
}