<?php
/*
 * =========================================================================
 * // WEEK 10 - TASK 03: RESTFUL API ROUTING (SHIFT PLATFORM)
 * Mendaftarkan endpoint RESTful API Layanan SHIFT di prefix '/api/services'
 * menggunakan Route::apiResource('services', ServiceApiController::class).
 * =========================================================================
 */

use App\Http\Controllers\Api\ServiceApiController; // WEEK 10 - TASK 03
use Illuminate\Support\Facades\Route;

// WEEK 10 - TASK 03: Resource Routing RESTful API Layanan SHIFT
// Menghasilkan 5 endpoint standar:
// - GET    /api/services       -> index   (200 OK)
// - POST   /api/services       -> store   (201 Created / 422 Validation Error)
// - GET    /api/services/{id}  -> show    (200 OK / 404 Not Found)
// - PUT    /api/services/{id}  -> update  (200 OK / 404 Not Found / 422 Validation Error)
// - PATCH  /api/services/{id}  -> update  (200 OK / 404 Not Found / 422 Validation Error)
// - DELETE /api/services/{id}  -> destroy (200 OK / 404 Not Found)
Route::apiResource('services', ServiceApiController::class)->names('api.services');
