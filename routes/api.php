<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import semua Controller yang kita gunakan
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KodeAssetController;
use App\Http\Controllers\Api\JabatanController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\PeminjamanAssetController;
use App\Http\Controllers\Api\PublicBarangController;
use App\Http\Controllers\Api\ResumePaktaIntegritasController;

/*
|--------------------------------------------------------------------------
| Rute API
|--------------------------------------------------------------------------
*/

// === RUTE PUBLIK ===
Route::post('/login', [AuthController::class, 'login']);
Route::get('/public/scan/{id}', [PublicBarangController::class, 'show']);


// === RUTE TERPROTEKSI ===
Route::middleware('auth:sanctum')->group(function () {
    
    // Autentikasi
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    
    // --- Rute Helper (Spesifik) ---
    Route::get('/kode-assets/level', [KodeAssetController::class, 'getByLevel']);
    Route::get('/list/pegawai', [UserController::class, 'getPegawaiList']);
    Route::get('/list/barang-tersedia', [BarangController::class, 'getAvailableList']);

    
    // --- Rute Pemanfaatan Aset (MANUAL EKSPLISIT) ---
    // (Menggantikan apiResource)
    Route::get('/pemanfaatan', [PeminjamanAssetController::class, 'index']);
    Route::post('/pemanfaatan', [PeminjamanAssetController::class, 'store']);
    
    Route::get('/pemanfaatan/history/{id}', [PeminjamanAssetController::class, 'getHistory']);
    Route::post('/pemanfaatan/{id}/upload-pakta', [PeminjamanAssetController::class, 'uploadPakta']);
    Route::post('/pemanfaatan/{id}/approve-pakta', [PeminjamanAssetController::class, 'approvePakta']); 
    Route::post('/pemanfaatan/{id}/reject-pakta', [PeminjamanAssetController::class, 'rejectPakta']);
    Route::put('/pemanfaatan/{id}/waiting', [PeminjamanAssetController::class, 'updateWaiting']);
    Route::post('/pemanfaatan/{id}/cancel-waiting', [PeminjamanAssetController::class, 'cancelWaiting']);
    Route::post('/pemanfaatan/{id}/tarik-aset', [PeminjamanAssetController::class, 'tarikAset']);

    // --- Rute Resume ---
    Route::get('/resume/pakta-integritas', [ResumePaktaIntegritasController::class, 'index']);
    Route::get('/resume/pakta-integritas/{pegawaiId}/excel', [ResumePaktaIntegritasController::class, 'downloadExcel']);
    Route::get('/resume/pakta-integritas/{pegawaiId}/pdf', [ResumePaktaIntegritasController::class, 'downloadPdf']);

    
    // --- Rute Resource Standar (CRUD) ---
    // (Controller lain tetap aman pakai apiResource)
    
    Route::apiResource('kode-assets', KodeAssetController::class);
    Route::apiResource('jabatans', JabatanController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('barangs', BarangController::class);
    
});