<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - LARAVEL WEB ROUTES, AUTHENTICATION & ELOQUENT CRUD
 * - Week 9 Task 01: Tabel 'services', 'mitra_applications', & 'users'
 * - Week 9 Task 02: Eloquent Model Service, MitraApplication, & User
 * - Week 9 Task 03: Universal Auth (/login, /register, /logout),
 *                   Full Mitra Registration (/daftar-mitra), & Admin (/admin/*)
 * =========================================================================
 */

use App\Models\MitraApplication;
use App\Models\Service;
use App\Models\User;
use App\Support\ShiftPlatformData;
use Database\Seeders\ServiceSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 0. FILE SERVER STORAGE DOKUMEN MITRA (/storage/dokumen-mitra/*)
// =========================================================================
Route::get('/storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mimeMap = [
        'svg'  => 'image/svg+xml',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
    ];

    $headers = isset($mimeMap[$ext]) ? ['Content-Type' => $mimeMap[$ext]] : [];
    return response()->file($fullPath, $headers);
})->where('path', '.*');


// =========================================================================
// 1. HALAMAN DEPAN PELANGGAN ('/') — READ-ONLY DARI DATABASE
// WEEK 9 - TASK 02 & TASK 03: Menampilkan katalog layanan 100% dari database
// =========================================================================
$customerHomeHandler = function (Request $request) {
    $shift = new ShiftPlatformData();

    $selectedCategory = strtolower(trim((string) $request->query('category', 'all')));
    if (!in_array($selectedCategory, ['all', 'moving', 'cleaning'])) {
        $selectedCategory = 'all';
    }

    // WEEK 9 - TASK 02: Mengambil data layanan dari database menggunakan Service::all() / Eloquent
    $services = ($selectedCategory === 'all')
        ? Service::all()
        : Service::where('kategori', $selectedCategory)->get();

    return view('shift', [
        'shift'             => $shift,
        'profile'           => $shift->getProfile(),
        'services'          => $services,
        'fleetSpecs'        => $shift->getFleetSpecs(),
        'trustBadges'       => $shift->getTrustBadges(),
        'whyChooseFeatures' => $shift->getWhyChooseFeatures(),
        'selectedCategory'  => $selectedCategory,
        'totalServices'     => $services->count(),
        'countAll'          => Service::count(),
        'countMoving'       => Service::where('kategori', 'moving')->count(),
        'countCleaning'     => Service::where('kategori', 'cleaning')->count(),
    ]);
};

Route::get('/', $customerHomeHandler)->name('shift.home');
Route::get('/index.html', $customerHomeHandler);


// =========================================================================
// 2. SISTEM AUTENTIKASI LENGKAP: SIGN IN (/login), SIGN UP (/register), LOGOUT (/logout)
// =========================================================================

// SIGN IN UNIVERSAL (GET /login)
Route::get('/login', function () {
    $authUser = session('shift_auth_user');
    if ($authUser) {
        if (($authUser['role'] ?? '') === 'admin') {
            return redirect('/admin/services');
        }
        return redirect('/');
    }
    if (session('shift_admin_logged_in')) {
        return redirect('/admin/services');
    }

    return view('auth.login');
})->name('login');

// SIGN IN UNIVERSAL HANDLER (POST /login)
$universalLoginHandler = function (Request $request) {
    $identifier = trim((string) $request->input('email', ''));
    $emailLower = strtolower($identifier);
    $password   = (string) $request->input('password', '');

    // 1. Cek Kredensial Admin (Invite-Only: admin@shift.id / shiftadmin123)
    if ($emailLower === 'admin@shift.id' && $password === 'shiftadmin123') {
        session([
            'shift_admin_logged_in' => true,
            'shift_admin_email'     => 'admin@shift.id',
            'shift_auth_user'       => [
                'id'    => 0,
                'name'  => 'Administrator SHIFT',
                'email' => 'admin@shift.id',
                'role'  => 'admin',
            ],
        ]);

        return redirect('/admin/services')
            ->with('success', 'Selamat datang kembali di SHIFT Admin Command Center.');
    }

    // 2. Cek Akun Pengguna di Tabel 'users' (Pelanggan / Mitra / Admin)
    $user = User::where('email', $emailLower)
        ->orWhere('phone', $identifier)
        ->first();

    if ($user && Hash::check($password, $user->password)) {
        Auth::login($user);
        $role = $user->role ?: 'pelanggan';

        session([
            'shift_auth_user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role'  => $role,
            ],
        ]);

        if ($role === 'admin') {
            session([
                'shift_admin_logged_in' => true,
                'shift_admin_email'     => $user->email,
            ]);
            return redirect('/admin/services')
                ->with('success', "Selamat datang, {$user->name}!");
        }

        if ($role === 'mitra') {
            return redirect('/mitra-portal.html')
                ->with('success', "Selamat bertugas, Mitra {$user->name}!");
        }

        return redirect('/')
            ->with('success', "Selamat datang kembali, {$user->name}! Silakan pilih layanan SHIFT yang Anda butuhkan.");
    }

    // 3. Cek Akun Mitra dari Tabel 'mitra_applications'
    $mitraApp = MitraApplication::where('email', $emailLower)
        ->orWhere('no_hp', $identifier)
        ->first();

    if ($mitraApp && ($password === 'mitra123' || strlen($password) >= 4)) {
        session([
            'shift_auth_user' => [
                'id'    => $mitraApp->id,
                'name'  => $mitraApp->nama_lengkap,
                'email' => $mitraApp->email,
                'phone' => $mitraApp->no_hp,
                'role'  => 'mitra',
            ],
        ]);

        if ($mitraApp->status === 'disetujui') {
            return redirect('/mitra-portal.html');
        }

        return redirect('/daftar-mitra')
            ->with('success', "Selamat datang, {$mitraApp->nama_lengkap}! Status lamaran mitra Anda saat ini: " . strtoupper($mitraApp->status) . ".");
    }

    return redirect('/login')
        ->withInput($request->only('email'))
        ->with('error', 'Email/No. WhatsApp atau kata sandi tidak sesuai. Silakan periksa kembali.');
};

Route::post('/login', $universalLoginHandler)->name('login.submit');

// Redirect /admin/login ke /login agar alur login menyatu
Route::get('/admin/login', function () {
    if (session('shift_admin_logged_in')) {
        return redirect('/admin/services');
    }
    return redirect('/login');
})->name('admin.login');

Route::post('/admin/login', $universalLoginHandler)->name('admin.login.submit');

// SIGN UP PUBLIK (GET /register & POST /register — Khusus Pelanggan & Mitra Lapangan)
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|max:255|unique:users,email',
        'phone'    => 'required|string|max:40',
        'password' => 'required|string|min:6|confirmed',
    ]);

    // Simpan akun Pelanggan baru ke database dengan password ter-enkripsi Hash::make()
    $user = User::create([
        'name'     => $validated['name'],
        'email'    => strtolower(trim($validated['email'])),
        'phone'    => trim($validated['phone']),
        'role'     => 'pelanggan',
        'password' => Hash::make($validated['password']),
    ]);

    Auth::login($user);
    session([
        'shift_auth_user' => [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role'  => 'pelanggan',
        ],
    ]);

    return redirect('/')
        ->with('success', "Pendaftaran berhasil! Selamat datang di SHIFT, {$user->name}. Akun Pelanggan Anda telah aktif.");
})->name('register.submit');

// LOGOUT UNIVERSAL (POST /logout & /admin/logout)
$universalLogoutHandler = function (Request $request) {
    Auth::logout();
    session()->forget(['shift_auth_user', 'shift_admin_logged_in', 'shift_admin_email']);

    return redirect('/login')
        ->with('success', 'Anda telah berhasil keluar dari sesi akun SHIFT.');
};

Route::post('/logout', $universalLogoutHandler)->name('logout');
Route::get('/logout', $universalLogoutHandler);
Route::post('/admin/logout', $universalLogoutHandler)->name('admin.logout');
Route::get('/admin/logout', $universalLogoutHandler);


// =========================================================================
// 3. HALAMAN PENDAFTARAN PEKERJA / MITRA LENGKAP ('/daftar-mitra')
// Menyimpan seluruh biodata, spesifikasi armada/fisik/cleaner, serta upload
// file KTP & dokumen pendukung ke tabel 'mitra_applications'
// =========================================================================
Route::get('/daftar-mitra', function () {
    return view('daftar-mitra');
})->name('mitra.register.form');

$mitraStoreHandler = function (Request $request) {
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'pdf'];
    $extRule = function ($attribute, $value, $fail) use ($allowedExts) {
        if (!$value instanceof \Symfony\Component\HttpFoundation\File\UploadedFile) {
            $fail("Berkas {$attribute} tidak valid.");
            return;
        }
        $ext = strtolower($value->getClientOriginalExtension() ?: pathinfo($value->getClientOriginalName(), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            $fail("Format berkas {$attribute} harus berupa JPG, PNG, WEBP, SVG, atau PDF.");
        }
    };

    $validated = $request->validate([
        'nama_lengkap'      => 'required|string|max:255',
        'no_hp'             => 'required|string|max:40',
        'email'             => 'required|email|max:255',
        'domisili'          => 'required|string|max:255',
        'bidang_keahlian'   => 'nullable|string|max:100',
        'armada'            => 'nullable|string|max:100',
        'dokumen_ktp'       => ['required', $extRule],
        'dokumen_pendukung' => ['nullable', $extRule],
        'catatan_pelamar'   => 'nullable|string|max:2000',
    ]);

    // 1. Simpan file KTP (wajib) ke storage/app/public/dokumen-mitra
    $ktpFile = $request->file('dokumen_ktp');
    $ktpExt = strtolower($ktpFile->getClientOriginalExtension() ?: 'png');
    $ktpPath = $ktpFile->storeAs('dokumen-mitra', 'ktp_' . time() . '_' . uniqid() . '.' . $ktpExt, 'public');

    // 2. Simpan file Dokumen Pendukung (cek dokumen_pendukung atau berkas lainnya di form lengkap)
    $pendukungPath = null;
    $secondaryFileKeys = [
        'dokumen_pendukung',
        'file_stnk',
        'file_skck',
        'foto_depan',
        'foto_samping',
        'file_sehat',
        'file_foto_diri',
        'file_cv',
        'file_sertifikat',
        'file_kir',
    ];
    foreach ($secondaryFileKeys as $fileKey) {
        if ($request->hasFile($fileKey)) {
            $secFile = $request->file($fileKey);
            $secExt = strtolower($secFile->getClientOriginalExtension() ?: 'png');
            $pendukungPath = $secFile->storeAs('dokumen-mitra', 'doc_' . time() . '_' . uniqid() . '.' . $secExt, 'public');
            break;
        }
    }

    // 3. Gabungkan detail tambahan dari form lengkap ke dalam catatan_pelamar
    $details = [];
    if ($request->filled('nik')) {
        $details[] = 'NIK: ' . $request->input('nik');
    }
    if ($request->filled('sub_role')) {
        $details[] = 'Kategori: ' . strtoupper((string) $request->input('sub_role'));
    }
    if ($request->filled('jenis_sim')) {
        $details[] = 'SIM: ' . $request->input('jenis_sim') . ($request->filled('nomor_sim') ? ' (' . $request->input('nomor_sim') . ')' : '');
    }
    if ($request->filled('plat_armada')) {
        $details[] = 'Armada: ' . $request->input('plat_armada') . ' (' . $request->input('kepemilikan_armada', 'Milik Sendiri') . ')';
    }
    if ($request->filled('kapasitas_angkat')) {
        $details[] = 'Angkat Beban: ' . $request->input('kapasitas_angkat');
    }
    if (is_array($request->input('keahlian_cleaner')) && count($request->input('keahlian_cleaner')) > 0) {
        $details[] = 'Spesialisasi Clean: ' . implode(', ', $request->input('keahlian_cleaner'));
    }
    if ($request->filled('catatan_pelamar')) {
        $details[] = $request->input('catatan_pelamar');
    }

    $subRole = strtolower((string) $request->input('sub_role', 'driver'));
    $bidang = $validated['bidang_keahlian'] ?? 'Kru Pindahan';
    if (!in_array($bidang, ['Kru Pindahan', 'Cleaner / Bersih-Bersih', 'Keduanya'])) {
        $bidang = ($subRole === 'cleaner') ? 'Cleaner / Bersih-Bersih' : 'Kru Pindahan';
    }

    $armadaVal = $validated['armada'] ?? 'Pick-Up';
    if ($subRole === 'helper' || $subRole === 'cleaner') {
        $armadaVal = $request->input('armada', 'Tidak Ada');
    }

    $application = MitraApplication::create([
        'nama_lengkap'        => $validated['nama_lengkap'],
        'no_hp'               => $validated['no_hp'],
        'email'               => $validated['email'],
        'domisili'            => $validated['domisili'],
        'bidang_keahlian'     => $bidang,
        'armada'              => $armadaVal ?: 'Tidak Ada',
        'dokumen_ktp'         => $ktpPath,
        'dokumen_pendukung'   => $pendukungPath,
        'catatan_pelamar'     => !empty($details) ? implode(' | ', $details) : null,
        'status'              => 'pending',
        'status_ketersediaan' => 'Online / Tersedia',
    ]);

    return redirect('/daftar-mitra')
        ->with('success', "Terima kasih, {$application->nama_lengkap}! Berkas pendaftaran Mitra (#REG-SHIFT-" . sprintf('%04d', $application->id) . ") beserta dokumen KTP Anda telah diterima dan sedang diverifikasi Tim Admin SHIFT.");
};

Route::post('/daftar-mitra', $mitraStoreHandler)->name('mitra.store');


// =========================================================================
// 4. PANEL ADMIN COMMAND CENTER: MANAJEMEN LAYANAN & TARIF ('/admin/services')
// WEEK 9 - TASK 02 & TASK 03: Full Eloquent CRUD Layanan SHIFT
// =========================================================================
Route::get('/admin/services', function (Request $request) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login')
            ->with('error', 'Silakan Sign In menggunakan akun Administrator untuk mengakses Command Center.');
    }

    $shift = new ShiftPlatformData();
    $selectedCategory = strtolower(trim((string) $request->query('category', 'all')));
    if (!in_array($selectedCategory, ['all', 'moving', 'cleaning'])) {
        $selectedCategory = 'all';
    }

    $services = ($selectedCategory === 'all')
        ? Service::all()
        : Service::where('kategori', $selectedCategory)->get();

    $editingService = null;
    if ($request->filled('edit')) {
        $editingService = Service::find((int) $request->query('edit'));
    }

    return view('admin.services', [
        'shift'            => $shift,
        'services'         => $services,
        'selectedCategory' => $selectedCategory,
        'totalServices'    => $services->count(),
        'countAll'         => Service::count(),
        'countMoving'      => Service::where('kategori', 'moving')->count(),
        'countCleaning'    => Service::where('kategori', 'cleaning')->count(),
        'editingService'   => $editingService,
    ]);
})->name('admin.services.index');

Route::post('/admin/services', function (Request $request) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $validated = $request->validate([
        'nama'      => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'kategori'  => 'nullable|string|in:moving,cleaning',
        'harga'     => 'nullable|numeric|min:0',
        'ikon'      => 'nullable|string|max:60',
        'badge'     => 'nullable|string|max:60',
    ]);

    $kategori     = $validated['kategori'] ?? 'moving';
    $defaultLabel = ($kategori === 'cleaning') ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik';
    $defaultIcon  = ($kategori === 'cleaning') ? 'cleaning_services' : 'local_shipping';
    $defaultBadge = ($kategori === 'cleaning') ? 'Steril UV-C & Eco-Clean' : 'Armada Siap 24/7';

    // WEEK 9 - TASK 02 & TASK 03: Service::create()
    $service = Service::create([
        'nama'           => $validated['nama'],
        'deskripsi'      => $validated['deskripsi'],
        'kategori'       => $kategori,
        'kategori_label' => $defaultLabel,
        'harga'          => isset($validated['harga']) && $validated['harga'] !== '' ? (int) $validated['harga'] : 50000,
        'ikon'           => !empty($validated['ikon']) ? $validated['ikon'] : $defaultIcon,
        'badge'          => !empty($validated['badge']) ? $validated['badge'] : $defaultBadge,
    ]);

    return redirect('/admin/services')
        ->with('success', "Layanan baru \"{$service->nama}\" berhasil disimpan dan langsung aktif di katalog pelanggan.");
})->name('admin.services.store');

Route::get('/admin/services/{id}/edit', function (int $id) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $service = Service::findOrFail($id);
    return redirect('/admin/services?edit=' . $service->id . '#form-layanan');
})->name('admin.services.edit');

Route::put('/admin/services/{id}', function (Request $request, int $id) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $service = Service::findOrFail($id);

    $validated = $request->validate([
        'nama'      => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'kategori'  => 'nullable|string|in:moving,cleaning',
        'harga'     => 'nullable|numeric|min:0',
        'ikon'      => 'nullable|string|max:60',
        'badge'     => 'nullable|string|max:60',
    ]);

    $kategori     = $validated['kategori'] ?? $service->kategori ?? 'moving';
    $defaultLabel = ($kategori === 'cleaning') ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik';
    $defaultIcon  = ($kategori === 'cleaning') ? 'cleaning_services' : 'local_shipping';
    $defaultBadge = ($kategori === 'cleaning') ? 'Steril UV-C & Eco-Clean' : 'Armada Siap 24/7';

    $service->update([
        'nama'           => $validated['nama'],
        'deskripsi'      => $validated['deskripsi'],
        'kategori'       => $kategori,
        'kategori_label' => $defaultLabel,
        'harga'          => isset($validated['harga']) && $validated['harga'] !== '' ? (int) $validated['harga'] : (int) $service->harga,
        'ikon'           => !empty($validated['ikon']) ? $validated['ikon'] : $defaultIcon,
        'badge'          => !empty($validated['badge']) ? $validated['badge'] : $defaultBadge,
    ]);

    return redirect('/admin/services')
        ->with('success', "Perubahan layanan \"{$service->nama}\" berhasil disimpan.");
})->name('admin.services.update');

Route::delete('/admin/services/{id}', function (int $id) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $service = Service::findOrFail($id);
    $nama    = $service->nama;
    $service->delete();

    return redirect('/admin/services')
        ->with('success', "Layanan \"{$nama}\" telah berhasil dihapus dari katalog.");
})->name('admin.services.destroy');

Route::post('/admin/services/seed', function () {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    (new ServiceSeeder())->run();

    return redirect('/admin/services')
        ->with('success', 'Daftar layanan standar SHIFT berhasil dipulihkan.');
})->name('admin.services.seed');


// =========================================================================
// 5. PANEL ADMIN COMMAND CENTER: VERIFIKASI PENDAFTAR MITRA ('/admin/mitra')
// =========================================================================
Route::get('/admin/mitra', function () {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $applications = MitraApplication::latest()->get();

    return view('admin.mitra', [
        'applications' => $applications,
    ]);
})->name('admin.mitra.index');

Route::post('/admin/mitra/{id}/status', function (Request $request, int $id) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $validated = $request->validate([
        'status' => 'required|string|in:pending,disetujui,ditolak',
    ]);

    $app = MitraApplication::findOrFail($id);
    $app->update([
        'status'              => $validated['status'],
        'status_ketersediaan' => $validated['status'] === 'disetujui' ? ($app->status_ketersediaan ?: 'Online / Tersedia') : 'Nonaktif',
    ]);

    $label = strtoupper($validated['status']);
    $extra = $validated['status'] === 'disetujui' ? ' dan otomatis terdaftar sebagai Mitra Aktif.' : '.';

    return redirect('/admin/mitra')
        ->with('success', "Status lamaran mitra \"{$app->nama_lengkap}\" berhasil diperbarui menjadi {$label}{$extra}");
})->name('admin.mitra.status');

Route::delete('/admin/mitra/{id}', function (int $id) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $app  = MitraApplication::findOrFail($id);
    $nama = $app->nama_lengkap;
    $app->delete();

    return redirect('/admin/mitra')
        ->with('success', "Data pelamar mitra \"{$nama}\" telah dihapus.");
})->name('admin.mitra.destroy');


// =========================================================================
// 6. PANEL ADMIN COMMAND CENTER: PESANAN & LIVE DISPATCH ('/admin/orders')
// =========================================================================
$defaultOrders = [
    [
        'id'       => 1,
        'ticket'   => '#SHF-90412',
        'customer' => 'Dimas Pratama',
        'phone'    => '0812-3456-7890',
        'service'  => 'Jasa Pindahan Kos & Rumah (Pick-Up Box)',
        'route'    => 'Kost Melati Sleman → Apartemen Mataram City',
        'schedule' => 'Hari Ini • 10:00 WIB',
        'total'    => 'Rp 145.000',
        'mitra'    => 'Budi Santoso',
        'status'   => 'OTW',
    ],
    [
        'id'       => 2,
        'ticket'   => '#SHF-90418',
        'customer' => 'Nadia Putri Maharani',
        'phone'    => '0813-9988-7766',
        'service'  => 'Jasa Deep Cleaning & Sanitasi UV-C',
        'route'    => 'Kost Eksklusif Pogung Baru Blok C-12, Sleman',
        'schedule' => 'Hari Ini • 13:30 WIB',
        'total'    => 'Rp 135.000',
        'mitra'    => 'Siti Maryam',
        'status'   => 'Dikerjakan',
    ],
    [
        'id'       => 3,
        'ticket'   => '#SHF-90425',
        'customer' => 'Keluarga Hendrawan',
        'phone'    => '0811-4567-8901',
        'service'  => 'Paket Pindahan All-Inclusive SHIFT (Truk Engkel)',
        'route'    => 'Perumahan Grogol Indah → BSD City Tangerang',
        'schedule' => 'Hari Ini • 15:00 WIB',
        'total'    => 'Rp 385.000',
        'mitra'    => 'Hendra Wijaya',
        'status'   => 'Menunggu',
    ],
    [
        'id'       => 4,
        'ticket'   => '#SHF-90398',
        'customer' => 'Kevin Sanjaya',
        'phone'    => '0856-1122-3344',
        'service'  => 'Kru Angkut & Helper Profesional',
        'route'    => 'Apartemen Taman Melati Lt. 8 → Babarsari',
        'schedule' => 'Kemarin • 16:00 WIB',
        'total'    => 'Rp 85.000',
        'mitra'    => 'Budi Santoso',
        'status'   => 'Selesai',
    ],
];

Route::get('/admin/orders', function () use ($defaultOrders) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $orders = session('shift_admin_orders', $defaultOrders);
    $approvedMitras = MitraApplication::where('status', 'disetujui')->orderBy('nama_lengkap')->get();

    return view('admin.orders', [
        'orders'         => $orders,
        'approvedMitras' => $approvedMitras,
    ]);
})->name('admin.orders.index');

Route::post('/admin/orders/{id}/update', function (Request $request, int $id) use ($defaultOrders) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $orders = session('shift_admin_orders', $defaultOrders);
    $updatedTicket = '';

    foreach ($orders as &$ord) {
        if ((int) $ord['id'] === $id) {
            $ord['mitra']  = (string) $request->input('mitra', $ord['mitra']);
            $ord['status'] = (string) $request->input('status', $ord['status']);
            $updatedTicket = $ord['ticket'];
            break;
        }
    }
    session(['shift_admin_orders' => $orders]);

    return redirect('/admin/orders')
        ->with('success', "Pesanan {$updatedTicket} berhasil diperbarui (Mitra: {$request->input('mitra')}, Status: {$request->input('status')}).");
})->name('admin.orders.update');


// =========================================================================
// 7. PANEL ADMIN COMMAND CENTER: MITRA AKTIF & ARMADA ('/admin/staff')
// =========================================================================
Route::get('/admin/staff', function () {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $approvedMitras = MitraApplication::where('status', 'disetujui')->latest()->get();

    return view('admin.staff', [
        'approvedMitras' => $approvedMitras,
    ]);
})->name('admin.staff.index');

Route::post('/admin/staff/{id}/availability', function (Request $request, int $id) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $mitra = MitraApplication::findOrFail($id);
    $statusKetersediaan = (string) $request->input('status_ketersediaan', 'Online / Tersedia');

    $mitra->update([
        'status_ketersediaan' => $statusKetersediaan,
    ]);

    return redirect('/admin/staff')
        ->with('success', "Status ketersediaan mitra \"{$mitra->nama_lengkap}\" diperbarui menjadi: {$statusKetersediaan}.");
})->name('admin.staff.availability');


// =========================================================================
// 8. PANEL ADMIN COMMAND CENTER: KEUANGAN QRIS & PROMO ('/admin/finance')
// =========================================================================
$defaultPayments = [
    ['id' => 1, 'trx_id' => 'QRIS-20261129-01', 'ticket' => '#SHF-90412', 'customer' => 'Dimas Pratama', 'service' => 'Pindahan Kos & Rumah', 'method' => 'QRIS Bank Indonesia', 'amount' => 'Rp 145.000', 'time' => '10:02 WIB', 'status' => 'Lunas'],
    ['id' => 2, 'trx_id' => 'QRIS-20261129-02', 'ticket' => '#SHF-90418', 'customer' => 'Nadia Putri Maharani', 'service' => 'Deep Cleaning UV-C', 'method' => 'QRIS Bank Indonesia', 'amount' => 'Rp 135.000', 'time' => '13:31 WIB', 'status' => 'Lunas'],
    ['id' => 3, 'trx_id' => 'QRIS-20261129-03', 'ticket' => '#SHF-90425', 'customer' => 'Keluarga Hendrawan', 'service' => 'Paket Pindahan All-Inclusive', 'method' => 'QRIS / Virtual Account', 'amount' => 'Rp 385.000', 'time' => '14:55 WIB', 'status' => 'Menunggu'],
    ['id' => 4, 'trx_id' => 'QRIS-20261128-19', 'ticket' => '#SHF-90350', 'customer' => 'Rendra Kurniawan', 'service' => 'Sanitasi & Pest Control', 'method' => 'QRIS Bank Indonesia', 'amount' => 'Rp 125.000', 'time' => 'Kemarin', 'status' => 'Kadaluarsa'],
];

$defaultPromos = [
    ['code' => 'SHIFTHEMAT15', 'discount' => 'Potongan 15% Pemesanan Online (Maks. Rp 35.000)', 'status' => 'Aktif'],
    ['code' => 'PINDAHKOS20', 'discount' => 'Diskon Rp 20.000 Khusus Pindahan Kamar Kos Mahasiswa', 'status' => 'Aktif'],
    ['code' => 'CLEANUV25', 'discount' => 'Diskon Rp 25.000 Paket Deep Cleaning + UV-C Sterilisasi', 'status' => 'Aktif'],
];

Route::get('/admin/finance', function () use ($defaultPayments, $defaultPromos) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    return view('admin.finance', [
        'payments' => session('shift_admin_payments', $defaultPayments),
        'promos'   => session('shift_admin_promos', $defaultPromos),
    ]);
})->name('admin.finance.index');

Route::post('/admin/finance/payment/{id}', function (int $id) use ($defaultPayments) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $payments = session('shift_admin_payments', $defaultPayments);
    foreach ($payments as &$p) {
        if ((int) $p['id'] === $id) {
            $p['status'] = 'Lunas';
            break;
        }
    }
    session(['shift_admin_payments' => $payments]);

    return redirect('/admin/finance')
        ->with('success', "Status transaksi pembayaran #{$id} berhasil diverifikasi menjadi LUNAS.");
})->name('admin.finance.verify');

Route::post('/admin/finance/promo', function (Request $request) use ($defaultPromos) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $code     = strtoupper(trim((string) $request->input('code', 'SHIFTPROMO')));
    $discount = trim((string) $request->input('discount', 'Diskon Spesial Pelanggan SHIFT'));

    $promos = session('shift_admin_promos', $defaultPromos);
    array_unshift($promos, [
        'code'     => $code,
        'discount' => $discount,
        'status'   => 'Aktif',
    ]);
    session(['shift_admin_promos' => $promos]);

    return redirect('/admin/finance')
        ->with('success', "Kode promo baru \"{$code}\" berhasil ditambahkan.");
})->name('admin.finance.promo');


// =========================================================================
// 9. PANEL ADMIN COMMAND CENTER: ULASAN & KOMPLAIN ('/admin/feedback')
// =========================================================================
$defaultComplaints = [
    [
        'id'       => 1,
        'ticket'   => '#CMP-2041',
        'customer' => 'Rina Oktaviani',
        'service'  => 'Jasa Deep Cleaning & Sanitasi Ruangan',
        'issue'    => 'Permintaan jadwal ulang pembersihan balkon karena hujan deras saat pengerjaan.',
        'status'   => 'Menunggu Tindak Lanjut',
    ],
    [
        'id'       => 2,
        'ticket'   => '#CMP-2038',
        'customer' => 'Fajar Nugroho',
        'service'  => 'Jasa Pindahan Kos & Rumah',
        'issue'    => 'Penambahan 1 helper angkut di lokasi penjemputan lantai 3.',
        'status'   => 'Selesai Ditangani',
    ],
];

$defaultReviews = [
    [
        'customer' => 'Dimas Pratama',
        'service'  => 'Jasa Pindahan Kos & Rumah',
        'mitra'    => 'Budi Santoso',
        'rating'   => '5.0',
        'comment'  => 'Driver tepat waktu, barang kos aman dibungkus bubble wrap, proses pindahan cepat dan rapi!',
        'date'     => 'Hari Ini • Terverifikasi',
    ],
    [
        'customer' => 'Nadia Putri Maharani',
        'service'  => 'Jasa Deep Cleaning & Sanitasi Ruangan',
        'mitra'    => 'Siti Maryam',
        'rating'   => '5.0',
        'comment'  => 'Kamar kos dan kamar mandi kinclong seperti baru, kasur disedot hydro-vacuum bebas debu.',
        'date'     => 'Hari Ini • Terverifikasi',
    ],
    [
        'customer' => 'Kevin Sanjaya',
        'service'  => 'Kru Angkut & Helper Profesional',
        'mitra'    => 'Hendra Wijaya',
        'rating'   => '4.9',
        'comment'  => 'Kru sangat sopan dan sigap mengangkat lemari serta meja kerja ke lantai atas.',
        'date'     => 'Kemarin • Terverifikasi',
    ],
];

Route::get('/admin/feedback', function () use ($defaultComplaints, $defaultReviews) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    return view('admin.feedback', [
        'complaints' => session('shift_admin_complaints', $defaultComplaints),
        'reviews'    => $defaultReviews,
    ]);
})->name('admin.feedback.index');

Route::post('/admin/feedback/{id}/resolve', function (int $id) use ($defaultComplaints) {
    if (!session('shift_admin_logged_in')) {
        return redirect('/login');
    }

    $complaints = session('shift_admin_complaints', $defaultComplaints);
    $resolvedTicket = '';
    foreach ($complaints as &$c) {
        if ((int) $c['id'] === $id) {
            $c['status'] = 'Selesai Ditangani';
            $resolvedTicket = $c['ticket'];
            break;
        }
    }
    session(['shift_admin_complaints' => $complaints]);

    return redirect('/admin/feedback')
        ->with('success', "Tiket komplain {$resolvedTicket} berhasil ditandai sebagai SELESAI DITANGANI.");
})->name('admin.feedback.resolve');
