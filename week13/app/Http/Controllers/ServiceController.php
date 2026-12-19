<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 (SPRINT 08) - CONTROLLER & ROUTING ARCHITECTURE (SHIFT)
 * // WEEK 10 - TASK 01: Move CRUD into Controller & Routing
 * Memindahkan seluruh logika bisnis CRUD Layanan SHIFT dari routes/web.php
 * ke dalam ServiceController menggunakan Eloquent Model Service.
 * Alur Arsitektur MVC: User -> Route -> ServiceController -> Model Service -> Database -> View
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\User;
use App\Support\ShiftPlatformData;
use Database\Seeders\ServiceSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ServiceController extends Controller
{
    /**
     * Memastikan hanya Administrator yang sudah login yang dapat mengakses
     * aksi CRUD layanan di Panel Admin Command Center.
     */
    private function ensureAdminAuthenticated()
    {
        if (!session('shift_admin_logged_in')) {
            return redirect('/admin/login')
                ->with('error', 'Silakan Sign In menggunakan akun Administrator untuk mengakses Command Center.');
        }

        // WEEK 13 - TASK 03: Pastikan Admin yang login web memiliki JWT token aktif di session
        if (!session('shift_jwt_token')) {
            try {
                $adminEmail = session('shift_admin_email', 'admin@shift.id');
                $adminUser = User::firstOrCreate(
                    ['email' => $adminEmail],
                    [
                        'name'     => 'Administrator SHIFT',
                        'phone'    => '0811-0000-1111',
                        'role'     => 'admin',
                        'password' => Hash::make('shiftadmin123'),
                    ]
                );
                session(['shift_jwt_token' => auth('api')->login($adminUser)]);
            } catch (\Throwable $e) {
                // Abaikan jika gagal membuat token
            }
        }

        return null;
    }

    /**
     * Aturan validasi input layanan SHIFT.
     * // WEEK 10 - TASK 02: Add Request & Validation (nama max:100, deskripsi required, harga numeric min:0)
     */
    private function serviceValidationRules(): array
    {
        return [
            'nama'           => 'required|string|max:100',
            'deskripsi'      => 'required|string',
            'kategori'       => 'nullable|string|in:moving,cleaning',
            'kategori_label' => 'nullable|string|max:100',
            'harga'          => 'nullable|numeric|min:0',
            'ikon'           => 'nullable|string|max:60',
            'badge'          => 'nullable|string|max:60',
            'fitur'          => 'nullable|string',
        ];
    }

    /**
     * Pesan error validasi dalam bahasa Indonesia yang rapi dan informatif.
     * // WEEK 10 - TASK 02: Pesan error validasi kustom bahasa Indonesia
     */
    private function serviceValidationMessages(): array
    {
        return [
            'nama.required'      => 'Nama layanan wajib diisi.',
            'nama.string'        => 'Nama layanan harus berupa teks.',
            'nama.max'           => 'Nama layanan maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi layanan wajib diisi.',
            'deskripsi.string'   => 'Deskripsi layanan harus berupa teks.',
            'kategori.in'        => 'Kategori layanan harus berupa moving atau cleaning.',
            'harga.numeric'      => 'Tarif layanan harus berupa angka.',
            'harga.min'          => 'Tarif layanan tidak boleh bernilai negatif (minimal 0).',
            'ikon.max'           => 'Nama ikon maksimal 60 karakter.',
            'badge.max'          => 'Label badge maksimal 60 karakter.',
        ];
    }

    /**
     * Menampilkan halaman depan pelanggan ('/') dengan katalog layanan dinamis
     * yang diambil dari database melalui Eloquent Model Service.
     */
    public function customerHome(Request $request)
    {
        $shift = new ShiftPlatformData();

        $selectedCategory = strtolower(trim((string) $request->query('category', 'all')));
        if (!in_array($selectedCategory, ['all', 'moving', 'cleaning'])) {
            $selectedCategory = 'all';
        }

        // WEEK 10 - TASK 01: Mengambil katalog layanan dari database via Eloquent Model Service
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
    }

    // =========================================================================
    // WEEK 10 - TASK 01: index() — READ (Menampilkan daftar layanan di Panel Admin)
    // =========================================================================
    public function index(Request $request)
    {
        if ($redirect = $this->ensureAdminAuthenticated()) {
            return $redirect;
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
    }

    // =========================================================================
    // WEEK 10 - TASK 01: create() — FORM (Menampilkan form tambah layanan baru)
    // =========================================================================
    public function create(Request $request)
    {
        if ($redirect = $this->ensureAdminAuthenticated()) {
            return $redirect;
        }

        $shift = new ShiftPlatformData();
        $services = Service::all();

        return view('admin.services', [
            'shift'            => $shift,
            'services'         => $services,
            'selectedCategory' => 'all',
            'totalServices'    => $services->count(),
            'countAll'         => $services->count(),
            'countMoving'      => Service::where('kategori', 'moving')->count(),
            'countCleaning'    => Service::where('kategori', 'cleaning')->count(),
            'editingService'   => null,
        ]);
    }

    // =========================================================================
    // WEEK 10 - TASK 01: store(Request $request) — CREATE (Menyimpan layanan baru)
    // WEEK 10 - TASK 02: Request Validation (nama max:100, deskripsi required, harga numeric min:0)
    // =========================================================================
    public function store(Request $request)
    {
        if ($redirect = $this->ensureAdminAuthenticated()) {
            return $redirect;
        }

        // WEEK 10 - TASK 02: Validasi input data layanan baru dengan pesan bahasa Indonesia
        $validated = $request->validate(
            $this->serviceValidationRules(),
            $this->serviceValidationMessages()
        );

        $kategori     = $validated['kategori'] ?? 'moving';
        $defaultLabel = ($kategori === 'cleaning') ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik';
        $defaultIcon  = ($kategori === 'cleaning') ? 'cleaning_services' : 'local_shipping';
        $defaultBadge = ($kategori === 'cleaning') ? 'Steril UV-C & Eco-Clean' : 'Armada Siap 24/7';

        $service = Service::create([
            'nama'           => $validated['nama'],
            'deskripsi'      => $validated['deskripsi'],
            'kategori'       => $kategori,
            'kategori_label' => !empty($validated['kategori_label']) ? $validated['kategori_label'] : $defaultLabel,
            'harga'          => isset($validated['harga']) && $validated['harga'] !== '' ? (int) $validated['harga'] : 50000,
            'ikon'           => !empty($validated['ikon']) ? $validated['ikon'] : $defaultIcon,
            'badge'          => !empty($validated['badge']) ? $validated['badge'] : $defaultBadge,
            'fitur'          => $validated['fitur'] ?? null,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', "Layanan baru \"{$service->nama}\" berhasil disimpan dan langsung aktif di katalog pelanggan.");
    }

    // =========================================================================
    // WEEK 10 - TASK 01: edit($id) — FORM EDIT (Menampilkan form edit layanan)
    // =========================================================================
    public function edit($id)
    {
        if ($redirect = $this->ensureAdminAuthenticated()) {
            return $redirect;
        }

        $editingService = Service::findOrFail((int) $id);
        $shift = new ShiftPlatformData();
        $services = Service::all();

        return view('admin.services', [
            'shift'            => $shift,
            'services'         => $services,
            'selectedCategory' => 'all',
            'totalServices'    => $services->count(),
            'countAll'         => $services->count(),
            'countMoving'      => Service::where('kategori', 'moving')->count(),
            'countCleaning'    => Service::where('kategori', 'cleaning')->count(),
            'editingService'   => $editingService,
        ]);
    }

    // =========================================================================
    // WEEK 10 - TASK 01: update(Request $request, $id) — UPDATE (Memperbarui layanan)
    // WEEK 10 - TASK 02: Request Validation (nama max:100, deskripsi required, harga numeric min:0)
    // =========================================================================
    public function update(Request $request, $id)
    {
        if ($redirect = $this->ensureAdminAuthenticated()) {
            return $redirect;
        }

        $service = Service::findOrFail((int) $id);

        // WEEK 10 - TASK 02: Validasi input pembaruan data layanan dengan pesan bahasa Indonesia
        $validated = $request->validate(
            $this->serviceValidationRules(),
            $this->serviceValidationMessages()
        );

        $kategori     = $validated['kategori'] ?? $service->kategori ?? 'moving';
        $defaultLabel = ($kategori === 'cleaning') ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik';
        $defaultIcon  = ($kategori === 'cleaning') ? 'cleaning_services' : 'local_shipping';
        $defaultBadge = ($kategori === 'cleaning') ? 'Steril UV-C & Eco-Clean' : 'Armada Siap 24/7';

        $service->update([
            'nama'           => $validated['nama'],
            'deskripsi'      => $validated['deskripsi'],
            'kategori'       => $kategori,
            'kategori_label' => !empty($validated['kategori_label']) ? $validated['kategori_label'] : ($service->kategori_label ?: $defaultLabel),
            'harga'          => isset($validated['harga']) && $validated['harga'] !== '' ? (int) $validated['harga'] : (int) $service->harga,
            'ikon'           => !empty($validated['ikon']) ? $validated['ikon'] : ($service->ikon ?: $defaultIcon),
            'badge'          => !empty($validated['badge']) ? $validated['badge'] : ($service->badge ?: $defaultBadge),
            'fitur'          => array_key_exists('fitur', $validated) ? $validated['fitur'] : $service->fitur,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', "Perubahan layanan \"{$service->nama}\" berhasil disimpan.");
    }

    // =========================================================================
    // WEEK 10 - TASK 01: destroy($id) — DELETE (Menghapus layanan dari database)
    // =========================================================================
    public function destroy($id)
    {
        if ($redirect = $this->ensureAdminAuthenticated()) {
            return $redirect;
        }

        $service = Service::findOrFail((int) $id);
        $nama    = $service->nama;
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', "Layanan \"{$nama}\" telah berhasil dihapus dari katalog.");
    }

    /**
     * Memulihkan daftar layanan standar SHIFT melalui ServiceSeeder.
     */
    public function seedDefaults()
    {
        if ($redirect = $this->ensureAdminAuthenticated()) {
            return $redirect;
        }

        (new ServiceSeeder())->run();

        return redirect()->route('admin.services.index')
            ->with('success', 'Daftar layanan standar SHIFT berhasil dipulihkan.');
    }
}
