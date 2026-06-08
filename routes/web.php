<?php

use Illuminate\Support\Facades\Route;

// use Illuminate\Support\Facades\Hash; // 1. Import Facade Hash

// Route::get('/generate-hash', function () {
//     // 2. Teks yang akan di-hash
//     $password = 'password';
    
//     // 3. Menggunakan fungsi Hash::make()
//     $hashedPassword = Hash::make($password);
    
//     return $hashedPassword;
//     // Output: $2y$10$.................... (string bcrypt)
// });

// Route untuk SPA. 
// Menangkap semua route KECUALI yang diawali dengan 'api/'
// agar tidak mengganggu request ke backend.
Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api).*$');


