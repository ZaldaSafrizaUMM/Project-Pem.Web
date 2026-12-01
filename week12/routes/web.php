<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 (SPRINT 08) - CONTROLLER & ROUTING ARCHITECTURE
 * // WEEK 10 - TASK 01: Move CRUD into Controller & Routing
 * Seluruh logika CRUD Layanan SHIFT, Autentikasi, Pendaftaran Mitra, dan
 * Operasional Admin Command Center telah dipindahkan dari closure ke Controller.
 * Alur Arsitektur: User -> Route -> Controller -> Model -> Database -> View
 * =========================================================================
 */

use App\Http\Controllers\AdminCommandCenterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 0. FILE SERVER STORAGE DOKUMEN MITRA (/storage/dokumen-mitra/*)
// =========================================================================
Route::get('/storage/{path}', [MitraController::class, 'serveStorageFile'])
    ->where('path', '.*')
    ->name('storage.file');

// =========================================================================
// 1. HALAMAN DEPAN PELANGGAN ('/') — KATALOG DINAMIS DARI ServiceController
// // WEEK 10 - TASK 01: User -> Route -> ServiceController -> Model Service -> View
// =========================================================================
Route::get('/', [ServiceController::class, 'customerHome'])->name('shift.home');
Route::get('/index.html', [ServiceController::class, 'customerHome']);

// =========================================================================
// 2. SISTEM AUTENTIKASI TERPADU (Sign In, Sign Up, Logout) — AuthController
// =========================================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/admin/login', [AuthController::class, 'redirectAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
Route::get('/admin/logout', [AuthController::class, 'logout']);

// =========================================================================
// 3. HALAMAN PENDAFTARAN PEKERJA / MITRA LENGKAP ('/daftar-mitra') — MitraController
// // WEEK 12 - TASK 02: Build File Upload & Private Storage (POST /daftar-mitra)
// =========================================================================
Route::get('/daftar-mitra', [MitraController::class, 'create'])->name('mitra.register.form');
Route::post('/daftar-mitra', [MitraController::class, 'store'])->name('mitra.store');

// =========================================================================
// 4. PANEL ADMIN COMMAND CENTER: CRUD LAYANAN SHIFT ('/admin/services')
// // WEEK 10 - TASK 01: Move CRUD into Controller & Routing (ServiceController)
// - GET       /admin/services           -> ServiceController@index   (READ)
// - GET       /admin/services/create    -> ServiceController@create  (FORM CREATE)
// - POST      /admin/services           -> ServiceController@store   (CREATE)
// - GET       /admin/services/{id}/edit -> ServiceController@edit    (FORM EDIT)
// - PUT/PATCH /admin/services/{id}      -> ServiceController@update  (UPDATE)
// - DELETE    /admin/services/{id}      -> ServiceController@destroy (DELETE)
// =========================================================================
Route::get('/admin/services', [ServiceController::class, 'index'])->name('admin.services.index');
Route::get('/admin/services/create', [ServiceController::class, 'create'])->name('admin.services.create');
Route::post('/admin/services', [ServiceController::class, 'store'])->name('admin.services.store');
Route::get('/admin/services/{id}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
Route::match(['put', 'patch'], '/admin/services/{id}', [ServiceController::class, 'update'])->name('admin.services.update');
Route::delete('/admin/services/{id}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');
Route::post('/admin/services/seed', [ServiceController::class, 'seedDefaults'])->name('admin.services.seed');

// Alias rute standar '/services' yang mengarah ke ServiceController yang sama
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
Route::match(['put', 'patch'], '/services/{id}', [ServiceController::class, 'update'])->name('services.update');
Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');

// =========================================================================
// 5. PANEL ADMIN COMMAND CENTER: VERIFIKASI MITRA ('/admin/mitra') — MitraController
// // WEEK 12 - TASK 02: Private Document Access & File Deletion Cleanup
// // WEEK 12 - TASK 04: Display & Secure Admin File Access (Middleware admin.auth)
// =========================================================================
Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/mitra', [MitraController::class, 'adminIndex'])->name('admin.mitra.index');

    // // WEEK 12 - TASK 04: Route buka preview & unduh dokumen privat Mitra khusus Admin
    Route::get('/admin/mitra/{id}/dokumen/{jenis}', [MitraController::class, 'showDokumen'])
        ->whereIn('jenis', ['ktp', 'pendukung'])
        ->name('admin.mitra.dokumen');
    Route::get('/admin/mitra/{id}/dokumen/{jenis}/download', [MitraController::class, 'downloadDokumen'])
        ->whereIn('jenis', ['ktp', 'pendukung'])
        ->name('admin.mitra.dokumen.download');

    // Alias kompatibilitas rute dokumen sebelumnya
    Route::get('/admin/mitra/{id}/document/{type}', [MitraController::class, 'showDocument'])
        ->whereIn('type', ['ktp', 'pendukung'])
        ->name('admin.mitra.document');

    Route::post('/admin/mitra/{id}/status', [MitraController::class, 'updateStatus'])->name('admin.mitra.status');
    Route::delete('/admin/mitra/{id}', [MitraController::class, 'destroy'])->name('admin.mitra.destroy');
});

// =========================================================================
// 6. PANEL ADMIN COMMAND CENTER: MENU OPERASIONAL — AdminCommandCenterController
// =========================================================================
Route::get('/admin/orders', [AdminCommandCenterController::class, 'orders'])->name('admin.orders.index');
Route::post('/admin/orders/{id}/update', [AdminCommandCenterController::class, 'updateOrder'])->name('admin.orders.update');

Route::get('/admin/staff', [AdminCommandCenterController::class, 'staff'])->name('admin.staff.index');
Route::post('/admin/staff/{id}/availability', [AdminCommandCenterController::class, 'updateStaffAvailability'])->name('admin.staff.availability');

Route::get('/admin/finance', [AdminCommandCenterController::class, 'finance'])->name('admin.finance.index');
Route::post('/admin/finance/payment/{id}', [AdminCommandCenterController::class, 'verifyPayment'])->name('admin.finance.verify');
Route::post('/admin/finance/promo', [AdminCommandCenterController::class, 'storePromo'])->name('admin.finance.promo');

Route::get('/admin/feedback', [AdminCommandCenterController::class, 'feedback'])->name('admin.feedback.index');
Route::post('/admin/feedback/{id}/resolve', [AdminCommandCenterController::class, 'resolveComplaint'])->name('admin.feedback.resolve');
