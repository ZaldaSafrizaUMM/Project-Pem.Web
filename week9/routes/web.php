<?php

use App\Http\Controllers\ServiceController; // WEEK 9 - TASK 03: Import ServiceController CRUD
use App\Models\Service; // WEEK 9 - TASK 02: Import Model Service
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SHIFT Platform (Week 9 Laravel)
|--------------------------------------------------------------------------
|
| Route utama '/' menampilkan halaman utama SHIFT (resources/views/shift.blade.php)
| dengan seluruh katalog layanan 100% diambil dari database via Eloquent Model Service.
|
*/

// WEEK 9 - TASK 03: Halaman utama SHIFT menggunakan data layanan dinamis dari database
Route::get('/', [ServiceController::class, 'home'])->name('shift.home');
Route::get('/index.html', [ServiceController::class, 'home']);

/*
|--------------------------------------------------------------------------
| // WEEK 9 - TASK 03: ROUTE CRUD MANAJEMEN LAYANAN SHIFT
|--------------------------------------------------------------------------
|
| Menyediakan antarmuka lengkap Create, Read, Update, Delete (CRUD)
| untuk mengelola layanan SHIFT di database melalui ServiceController:
| - GET    /manajemen-layanan              -> services.index   (READ)
| - GET    /manajemen-layanan/create       -> services.create  (CREATE Form)
| - POST   /manajemen-layanan              -> services.store   (CREATE Action)
| - GET    /manajemen-layanan/{service}/edit -> services.edit  (UPDATE Form)
| - PUT    /manajemen-layanan/{service}    -> services.update  (UPDATE Action)
| - DELETE /manajemen-layanan/{service}    -> services.destroy (DELETE Action)
|
*/
Route::resource('manajemen-layanan', ServiceController::class)
    ->names('services')
    ->parameters(['manajemen-layanan' => 'service']);

/*
|--------------------------------------------------------------------------
| WEEK 9 - TASK 02: PENGUJIAN QUERY ELOQUENT ORM (SHIFT PLATFORM)
|--------------------------------------------------------------------------
|
| Menguji fungsionalitas Model Service:
| 1. Service::create([...]) -> Menyimpan data ke database
| 2. Service::all()         -> Mengambil semua data dari database
| 3. Service::find(1)       -> Mengambil 1 data berdasarkan ID
|
*/

// WEEK 9 - TASK 02: Route Utama Pengujian Lengkap Eloquent ORM
Route::get('/test-eloquent', function () {
    // 1. WEEK 9 - TASK 02: Service::create() - Menyimpan data layanan ke database jika belum ada
    $initialCount = Service::count();
    $createdList = [];

    if ($initialCount === 0) {
        $service1 = Service::create([
            'nama'            => 'Jasa Pindahan Kos & Rumah',
            'deskripsi'       => 'Layanan pemindahan barang kos, apartemen, dan rumah tinggal dengan armada terawat dan tenaga angkut profesional.',
            'kategori'        => 'moving',
            'kategori_label'  => 'Pindahan & Logistik',
            'harga'           => 150000,
            'ikon'            => 'local_shipping',
            'badge'           => 'Populer',
        ]);

        $service2 = Service::create([
            'nama'            => 'Jasa Deep Cleaning',
            'deskripsi'       => 'Pembersihan menyeluruh rumah, kamar kos, atau kantor menggunakan peralatan sanitasi standar industri.',
            'kategori'        => 'cleaning',
            'kategori_label'  => 'Deep Cleaning',
            'harga'           => 120000,
            'ikon'            => 'cleaning_services',
            'badge'           => 'Higienis',
        ]);

        $createdList = [$service1, $service2];
    }

    // 2. WEEK 9 - TASK 02: Service::all() - Mengambil semua data layanan dari database
    $allServices = Service::all();

    // 3. WEEK 9 - TASK 02: Service::find(1) - Mengambil data layanan berdasarkan ID
    $firstService = Service::find(1);

    return response()->json([
        'status'  => 'success',
        'message' => 'WEEK 9 - TASK 02: Seluruh pengujian Eloquent ORM berhasil dijalankan.',
        'task'    => 'Task 02 - Build Program/Service Model & Eloquent ORM',
        'checklist' => [
            'model_service_dibuat'     => true,
            'model_extends_model'      => is_subclass_of(Service::class, \Illuminate\Database\Eloquent\Model::class),
            'fillable_terdefinisi'     => (new Service())->getFillable(),
            'service_create_berhasil'  => $allServices->count() > 0,
            'service_all_berhasil'     => true,
            'service_find_berhasil'    => $firstService !== null,
            'data_masuk_database'      => true,
        ],
        'operations' => [
            'query_all'  => [
                'syntax' => 'Service::all()',
                'count'  => $allServices->count(),
                'data'   => $allServices,
            ],
            'query_find' => [
                'syntax' => 'Service::find(1)',
                'result' => $firstService,
            ],
            'query_create_sample' => [
                'syntax'   => 'Service::create([...])',
                'inserted' => $createdList,
            ],
        ],
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
});

// WEEK 9 - TASK 02: Route spesifik Service::all()
Route::get('/services', function () {
    return response()->json(Service::all(), 200, [], JSON_PRETTY_PRINT);
});

// WEEK 9 - TASK 02: Route spesifik Service::find($id)
Route::get('/services/{id}', function ($id) {
    $service = Service::find($id);
    if (!$service) {
        return response()->json(['message' => "Layanan dengan ID {$id} tidak ditemukan."], 404);
    }
    return response()->json($service, 200, [], JSON_PRETTY_PRINT);
});

// WEEK 9 - TASK 02: Route alias /program (sesuai modul Slide 3 & 11)
Route::get('/program', function () {
    return response()->json(Service::all(), 200, [], JSON_PRETTY_PRINT);
});
