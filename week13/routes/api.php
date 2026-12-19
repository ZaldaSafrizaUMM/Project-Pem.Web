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
// // WEEK 13 - TASK 02: CONSUME SERVICE API VIA FETCH API (PUBLIC READ)
// // WEEK 11 - TASK 02: PROTECT SERVICE MUTATIONS WITH JWT MIDDLEWARE (auth:api)
// Endpoint READ katalog layanan SHIFT dapat diakses publik oleh frontend:
// - GET    /api/services          (Index - Ambil seluruh layanan, 200 OK)
// - GET    /api/services/{service}(Show - Ambil detail layanan, 200/404)
//
// Endpoint mutasi (CREATE, UPDATE, DELETE) tetap dilindungi JWT (auth:api):
// - POST   /api/services          (Store - Tambah layanan baru)
// - PUT    /api/services/{service}(Update - Perbarui layanan)
// - DELETE /api/services/{service}(Destroy - Hapus layanan)
// =========================================================================
Route::get('/services', [ServiceApiController::class, 'index'])->name('api.services.index');
Route::get('/services/{service}', [ServiceApiController::class, 'show'])->name('api.services.show');

Route::middleware('auth:api')->group(function () {
    // // WEEK 11 - TASK 02 & WEEK 13 - TASK 02: Proteksi mutasi CRUD RESTful API Layanan SHIFT
    Route::post('/services', [ServiceApiController::class, 'store'])->name('api.services.store');
    Route::match(['put', 'patch'], '/services/{service}', [ServiceApiController::class, 'update'])->name('api.services.update');
    Route::delete('/services/{service}', [ServiceApiController::class, 'destroy'])->name('api.services.destroy');
});

