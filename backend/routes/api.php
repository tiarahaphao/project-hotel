<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TipeKamarController;
use App\Http\Controllers\API\KamarController;
use App\Http\Controllers\API\PemesananController;
use App\Http\Controllers\API\PembayaranController;
use App\Http\Controllers\API\LaporanController;
use App\Http\Controllers\API\UserController;
use Illuminate\Support\Facades\Route;

// ==================== SEMUA ROUTE PUBLIC (TANPA AUTH) ====================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/login', function() {
    return response()->json(['message' => 'Method not allowed. Use POST.'], 405);
});
Route::get('/register', function() {
    return response()->json(['message' => 'Method not allowed. Use POST.'], 405);
});

// ==================== OTP EMAIL ROUTES ====================
Route::post('/send-otp-email', [AuthController::class, 'sendOtpEmail']);
Route::post('/verify-otp-email', [AuthController::class, 'verifyOtpEmail']);
Route::post('/reset-password-otp', [AuthController::class, 'resetPasswordWithOtp']);

// ==================== CHECK NAMA & EMAIL ====================
Route::post('/check-nama', [AuthController::class, 'checkNama']);
Route::post('/check-email', [AuthController::class, 'checkEmail']);

// ==================== TIPE KAMAR ROUTES ====================
Route::get('/tipe-kamar', [TipeKamarController::class, 'index']);
Route::get('/tipe-kamar/{id}', [TipeKamarController::class, 'show']);
Route::post('/tipe-kamar', [TipeKamarController::class, 'store']);
Route::put('/tipe-kamar/{id}', [TipeKamarController::class, 'update']);
Route::delete('/tipe-kamar/{id}', [TipeKamarController::class, 'destroy']);

// ==================== KAMAR ROUTES ====================
// PENTING: Route statis HARUS di atas route dengan {id}

Route::get('/kamar/cek-ketersediaan', [KamarController::class, 'cekKetersediaan']);
Route::post('/kamar/refresh-clean', [KamarController::class, 'refreshCleanStatus']); // ← TAMBAH INI

Route::get('/kamar', [KamarController::class, 'index']);
Route::post('/kamar', [KamarController::class, 'store']);
Route::put('/kamar/{id}/status', [KamarController::class, 'updateStatus']);
Route::put('/kamar/{id}', [KamarController::class, 'update']);
Route::delete('/kamar/{id}', [KamarController::class, 'destroy']);

// ==================== PEMESANAN ROUTES ====================
Route::get('/pemesanan/filter/tanggal', [PemesananController::class, 'filterByTanggal']);
Route::get('/pemesanan/filter/nama-tamu', [PemesananController::class, 'filterByNamaTamu']);
Route::post('/pemesanan/cek', [PemesananController::class, 'cekPesanan']);

Route::get('/pemesanan', [PemesananController::class, 'index']);
Route::post('/pemesanan', [PemesananController::class, 'store']);
Route::get('/pemesanan/{id}', [PemesananController::class, 'show']);
Route::get('/pemesanan/{id}/detail', [PemesananController::class, 'showWithDetail']);
Route::get('/pemesanan/{id}/cetak-bukti', [PemesananController::class, 'cetakBukti']);
Route::get('/pemesanan/{id}/qr', [PemesananController::class, 'getQrData']);
Route::put('/pemesanan/{id}/status', [PemesananController::class, 'updateStatus']);
Route::put('/pemesanan/{id}/checkout', [PemesananController::class, 'updateCheckout']);
Route::put('/pemesanan/{id}/confirm', [PemesananController::class, 'confirmPesanan']);
Route::put('/pemesanan/{id}/confirm-by-tamu', [PemesananController::class, 'confirmByTamu']);
Route::put('/pemesanan/{id}', [PemesananController::class, 'update']);
Route::post('/pemesanan/{id}/upload-bukti', [PemesananController::class, 'uploadBukti']);
Route::post('/pemesanan/{id}/konfirmasi-pembayaran', [PemesananController::class, 'konfirmasiPembayaran']);
Route::delete('/pemesanan/{id}', [PemesananController::class, 'destroy']);

// ==================== PEMBAYARAN ROUTES ====================
Route::post('/pembayaran', [PembayaranController::class, 'store']);
Route::post('/pembayaran/{id}/upload-bukti', [PembayaranController::class, 'uploadBukti']);
Route::get('/pembayaran/{id}', [PembayaranController::class, 'show']);

// ==================== LAPORAN ROUTES ====================
Route::get('/laporan/check-in-out-harian', [LaporanController::class, 'laporanHarian']);
Route::get('/laporan/pendapatan', [LaporanController::class, 'laporanPendapatan']);

// ==================== USERS ROUTES ====================
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'showById']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::post('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

// ==================== PROFILE ROUTES ====================
Route::get('/user', [AuthController::class, 'profile']);
Route::get('/profile', [AuthController::class, 'profile']);
Route::put('/profile', [AuthController::class, 'updateProfile']);
Route::put('/user', [AuthController::class, 'updateProfile']);
Route::post('/user/upload-foto', [AuthController::class, 'uploadFoto']);

// ==================== FORGOT & RESET PASSWORD ====================
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);