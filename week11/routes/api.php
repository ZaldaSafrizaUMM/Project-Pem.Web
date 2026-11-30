<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 & WEEK 11 - RESTFUL API & JWT AUTHENTICATION ROUTING
 * // WEEK 11 - TASK 01: Implement JWT Login (/api/login, /api/me, /api/logout)
 * // WEEK 10 - TASK 03: RESTful API Layanan SHIFT (/api/services)
 * =========================================================================
 */

use App\Http\Controllers\Api\AuthApiController; // WEEK 11 - TASK 01
use App\Http\Controllers\Api\ServiceApiController; // WEEK 10 - TASK 03
use Illuminate\Support\Facades\Route;

// =========================================================================
// WEEK 11 - TASK 01: JWT AUTHENTICATION ENDPOINTS
// - POST /api/login  -> AuthApiController@login  (Public - Generate JWT Token)
// - GET  /api/me     -> AuthApiController@me     (Protected by auth:api)
// - POST /api/logout -> AuthApiController@logout (Protected by auth:api)
// =========================================================================
Route::post('/login', [AuthApiController::class, 'login'])->name('api.login');

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');
});

// =========================================================================
// WEEK 10 - TASK 03: Resource Routing RESTful API Layanan SHIFT
// =========================================================================
Route::apiResource('services', ServiceApiController::class)->names('api.services');
