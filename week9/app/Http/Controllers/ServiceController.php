<?php

namespace App\Http\Controllers;

// WEEK 9 - TASK 03: Import Eloquent Model Service dan helper platform SHIFT
use App\Models\Service;
use App\Support\ShiftPlatformData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * =========================================================================
 * // WEEK 9 - TASK 03: BUILD CRUD MANAJEMEN LAYANAN SHIFT (ServiceController)
 * Mengelola alur Create, Read, Update, Delete (CRUD) data layanan SHIFT
 * secara penuh melalui Eloquent Model Service dan database.
 * =========================================================================
 */
class ServiceController extends Controller
{
    /**
     * // WEEK 9 - TASK 03: Menampilkan halaman utama SHIFT dengan data layanan 100% dari database
     */
    public function home(Request $request): View
    {
        $shift = new ShiftPlatformData();

        $category = strtolower(trim((string) $request->query('category', 'all')));
        if (!in_array($category, ['all', 'moving', 'cleaning'], true)) {
            $category = 'all';
        }

        // WEEK 9 - TASK 03: Mengambil seluruh data layanan dari database via Eloquent Model Service
        $servicesQuery = Service::query()->orderBy('id', 'asc');
        if ($category !== 'all') {
            $servicesQuery->where('kategori', $category);
        }
        $services = $servicesQuery->get();

        // WEEK 9 - TASK 03: Hitung jumlah layanan tiap kategori secara dinamis dari database
        $categoryCounts = [
            'all'      => Service::count(),
            'moving'   => Service::where('kategori', 'moving')->count(),
            'cleaning' => Service::where('kategori', 'cleaning')->count(),
        ];

        $profile = $shift->getProfile();
        $profile['total_services'] = $categoryCounts['all'];

        return view('shift', [
            'shift'             => $shift,
            'profile'           => $profile,
            'services'          => $services,
            'categoryCounts'    => $categoryCounts,
            'fleetSpecs'        => $shift->getFleetSpecs(),
            'trustBadges'       => $shift->getTrustBadges(),
            'whyChooseFeatures' => $shift->getWhyChooseFeatures(),
            'selectedCategory'  => $category,
            'totalServices'     => $services->count(),
        ]);
    }

    /**
     * // WEEK 9 - TASK 03: READ - Menampilkan daftar seluruh layanan SHIFT dari database
     */
    public function index(Request $request): View
    {
        $shift = new ShiftPlatformData();
        $search = trim((string) $request->query('q', ''));
        $category = strtolower(trim((string) $request->query('category', 'all')));
        if (!in_array($category, ['all', 'moving', 'cleaning'], true)) {
            $category = 'all';
        }

        // WEEK 9 - TASK 03: Query Eloquent Model Service dengan dukungan filter kategori & pencarian
        $services = Service::query()
            ->when($category !== 'all', fn ($query) => $query->where('kategori', $category))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        ->orWhere('kategori_label', 'like', "%{$search}%")
                        ->orWhere('badge', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();

        // WEEK 9 - TASK 03: Statistik ringkasan layanan langsung dari database
        $stats = [
            'total'    => Service::count(),
            'moving'   => Service::where('kategori', 'moving')->count(),
            'cleaning' => Service::where('kategori', 'cleaning')->count(),
        ];

        return view('services.index', [
            'shift'            => $shift,
            'services'         => $services,
            'stats'            => $stats,
            'selectedCategory' => $category,
            'search'           => $search,
        ]);
    }

    /**
     * // WEEK 9 - TASK 03: CREATE (Form) - Menampilkan form Tambah Layanan SHIFT
     */
    public function create(): View
    {
        return view('services.create', [
            'shift' => new ShiftPlatformData(),
            'icons' => Service::availableIcons(),
        ]);
    }

    /**
     * // WEEK 9 - TASK 03: CREATE (Store) - Menyimpan data layanan baru ke database via Service::create()
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateServiceData($request);

        // WEEK 9 - TASK 03: Simpan layanan baru ke tabel 'services'
        $service = Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with('success', "Layanan \"{$service->nama}\" berhasil ditambahkan ke database.");
    }

    /**
     * // WEEK 9 - TASK 03: Redirect detail route ke halaman Edit Layanan
     */
    public function show(Service $service): RedirectResponse
    {
        return redirect()->route('services.edit', $service);
    }

    /**
     * // WEEK 9 - TASK 03: UPDATE (Form) - Menampilkan form Edit Layanan untuk data tertentu
     */
    public function edit(Service $service): View
    {
        return view('services.edit', [
            'shift'   => new ShiftPlatformData(),
            'service' => $service,
            'icons'   => Service::availableIcons(),
        ]);
    }

    /**
     * // WEEK 9 - TASK 03: UPDATE (Action) - Memperbarui data layanan yang ada di database
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateServiceData($request);

        // WEEK 9 - TASK 03: Update record layanan melalui Eloquent Model Service
        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with('success', "Layanan \"{$service->nama}\" berhasil diperbarui di database.");
    }

    /**
     * // WEEK 9 - TASK 03: DELETE - Menghapus data layanan dari database
     */
    public function destroy(Service $service): RedirectResponse
    {
        $serviceName = $service->nama;

        // WEEK 9 - TASK 03: Hapus record layanan melalui Eloquent Model Service
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', "Layanan \"{$serviceName}\" berhasil dihapus dari database.");
    }

    /**
     * // WEEK 9 - TASK 03: Validasi & normalisasi input form Create/Update Layanan SHIFT
     */
    private function validateServiceData(Request $request): array
    {
        $validated = $request->validate([
            'nama'           => ['required', 'string', 'max:255'],
            'deskripsi'      => ['required', 'string', 'min:10'],
            'kategori'       => ['required', 'in:moving,cleaning'],
            'kategori_label' => ['nullable', 'string', 'max:100'],
            'harga'          => ['required', 'integer', 'min:0'],
            'ikon'           => ['nullable', 'string', 'max:64'],
            'badge'          => ['nullable', 'string', 'max:64'],
            'fitur'          => ['nullable', 'string'],
        ], [
            'nama.required'      => 'Nama layanan wajib diisi.',
            'nama.max'           => 'Nama layanan maksimal 255 karakter.',
            'deskripsi.required' => 'Deskripsi layanan wajib diisi.',
            'deskripsi.min'      => 'Deskripsi layanan minimal 10 karakter agar informatif.',
            'kategori.required'  => 'Kategori layanan wajib dipilih.',
            'kategori.in'        => 'Kategori layanan harus berupa Pindahan (moving) atau Deep Cleaning (cleaning).',
            'harga.required'     => 'Tarif dasar layanan wajib diisi.',
            'harga.integer'      => 'Tarif dasar harus berupa angka bulat (Rupiah).',
            'harga.min'          => 'Tarif dasar tidak boleh bernilai negatif.',
        ]);

        $isCleaning = $validated['kategori'] === 'cleaning';

        $validated['kategori_label'] = trim((string) ($validated['kategori_label'] ?? '')) !== ''
            ? trim((string) $validated['kategori_label'])
            : ($isCleaning ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik');

        $validated['ikon'] = trim((string) ($validated['ikon'] ?? '')) !== ''
            ? trim((string) $validated['ikon'])
            : ($isCleaning ? 'cleaning_services' : 'local_shipping');

        $validated['badge'] = trim((string) ($validated['badge'] ?? '')) !== ''
            ? trim((string) $validated['badge'])
            : ($isCleaning ? 'Higienis & Terjamin' : 'Armada Siap 24/7');

        $validated['fitur'] = trim((string) ($validated['fitur'] ?? '')) ?: null;

        return $validated;
    }
}
