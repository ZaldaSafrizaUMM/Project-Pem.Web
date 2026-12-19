<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 & WEEK 11 - RESTFUL API & JWT AUTHENTICATION ROUTING
 * // WEEK 11 - TASK 01: Implement JWT Login (/api/login, /api/me, /api/logout)
 * // WEEK 11 - TASK 02: Protect Service API with JWT Middleware (auth:api)
 * // WEEK 10 - TASK 03: RESTful API Layanan SHIFT (/api/services)
 * =========================================================================
 */

use App\Http\Controllers\Api\AuthApiController; // WEEK 11 - TASK 01
use App\Http\Controllers\Api\ServiceApiController; // WEEK 10 - TASK 03 & WEEK 11 - TASK 02
use Illuminate\Support\Facades\Route;

// =========================================================================
// WEEK 11 - TASK 01: JWT AUTHENTICATION ENDPOINTS (PUBLIC)
// - POST /api/login  -> AuthApiController@login  (Public - Generate JWT Token)
// =========================================================================
Route::post('/login', [AuthApiController::class, 'login'])->name('api.login');

// =========================================================================
// WEEK 11 - TASK 01: PROTECTED AUTH USER ENDPOINTS (auth:api)
// - GET  /api/me     -> AuthApiController@me     (Protected by auth:api)
// - POST /api/logout -> AuthApiController@logout (Protected by auth:api)
// =========================================================================
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');
});

// =========================================================================
// // WEEK 11 - TASK 02: PROTECT SERVICE API WITH JWT MIDDLEWARE (auth:api)
// Lindungi seluruh endpoint CRUD layanan SHIFT menggunakan middleware JWT (auth:api):
// - GET    /api/services          (Index - Ambil seluruh layanan)
// - POST   /api/services          (Store - Tambah layanan baru)
// - GET    /api/services/{id}     (Show - Ambil detail layanan)
// - PUT    /api/services/{id}     (Update - Perbarui layanan)
// - DELETE /api/services/{id}     (Destroy - Hapus layanan)
//
// Target Proteksi:
// - Tanpa token        -> Ditolak HTTP 401 Unauthorized
// - Token invalid      -> Ditolak HTTP 401 Unauthorized
// - Token valid        -> Diterima HTTP 200/201/200
// =========================================================================
Route::middleware('auth:api')->group(function () {
    // // WEEK 11 - TASK 02: Proteksi endpoint CRUD RESTful API Layanan SHIFT
    Route::apiResource('services', ServiceApiController::class)->names('api.services');
});

