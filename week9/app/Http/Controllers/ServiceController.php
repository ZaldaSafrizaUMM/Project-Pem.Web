<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - LARAVEL CRUD CONTROLLER (SHIFT PLATFORM)
 * - Week 9 Task 02: Eloquent ORM Operations (Service::all, find, create)
 * - Week 9 Task 03: Full CRUD Integration (Create, Read, Update, Delete)
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\ShiftPlatformData;
use Database\Seeders\ServiceSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// =========================================================================
// WEEK 9 - TASK 03: ServiceController (Full CRUD Eloquent Controller)
// Mengelola seluruh siklus Create, Read, Update, dan Delete data layanan SHIFT
// dari tabel 'services' di database dan meneruskannya ke Blade View.
// =========================================================================
class ServiceController extends Controller
{
    /**
     * READ: Menampilkan halaman utama SHIFT dengan 100% daftar layanan dari database.
     *
     * // WEEK 9 - TASK 02 & TASK 03 (READ)
     */
    public function index(Request $request): View
    {
        $shift = new ShiftPlatformData();

        // Filter kategori ('all', 'moving', 'cleaning')
        $selectedCategory = strtolower(trim((string) $request->query('category', 'all')));
        if (!in_array($selectedCategory, ['all', 'moving', 'cleaning'])) {
            $selectedCategory = 'all';
        }

        // Kata kunci pencarian opsional
        $searchQuery = trim((string) $request->query('search', ''));

        // WEEK 9 - TASK 02 & TASK 03: Query data layanan dari database menggunakan Eloquent Model Service
        $query = Service::query();

        if ($selectedCategory !== 'all') {
            $query->where('kategori', $selectedCategory);
        }

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('nama', 'like', "%{$searchQuery}%")
                  ->orWhere('deskripsi', 'like', "%{$searchQuery}%")
                  ->orWhere('kategori_label', 'like', "%{$searchQuery}%");
            });
        }

        $services = $query->orderBy('id', 'asc')->get();

        // Hitung statistik jumlah layanan langsung dari database
        $countAll      = Service::count();
        $countMoving   = Service::where('kategori', 'moving')->count();
        $countCleaning = Service::where('kategori', 'cleaning')->count();

        // Cek apakah pengguna sedang memilih layanan untuk di-edit (?edit=ID)
        $editingService = null;
        if ($request->filled('edit')) {
            // WEEK 9 - TASK 02: Penggunaan Service::find()
            $editingService = Service::find((int) $request->query('edit'));
        }

        return view('shift', [
            'shift'             => $shift,
            'profile'           => $shift->getProfile(),
            'services'          => $services,
            'fleetSpecs'        => $shift->getFleetSpecs(),
            'trustBadges'       => $shift->getTrustBadges(),
            'whyChooseFeatures' => $shift->getWhyChooseFeatures(),
            'selectedCategory'  => $selectedCategory,
            'searchQuery'       => $searchQuery,
            'totalServices'     => $services->count(),
            'countAll'          => $countAll,
            'countMoving'       => $countMoving,
            'countCleaning'     => $countCleaning,
            'editingService'    => $editingService,
        ]);
    }

    /**
     * CREATE: Menyimpan layanan baru ke tabel 'services' di database.
     *
     * // WEEK 9 - TASK 02 & TASK 03 (CREATE)
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'kategori'       => 'nullable|string|in:moving,cleaning',
            'kategori_label' => 'nullable|string|max:100',
            'harga'          => 'nullable|numeric|min:0',
            'ikon'           => 'nullable|string|max:60',
            'badge'          => 'nullable|string|max:60',
        ]);

        $kategori = $validated['kategori'] ?? 'moving';
        $defaultLabel = ($kategori === 'cleaning') ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik';
        $defaultIcon  = ($kategori === 'cleaning') ? 'cleaning_services' : 'local_shipping';
        $defaultBadge = ($kategori === 'cleaning') ? 'Steril UV-C & Eco-Clean' : 'Armada Siap 24/7';

        // WEEK 9 - TASK 02 & TASK 03: Menyimpan record baru menggunakan Service::create()
        $service = Service::create([
            'nama'           => $validated['nama'],
            'deskripsi'      => $validated['deskripsi'],
            'kategori'       => $kategori,
            'kategori_label' => !empty($validated['kategori_label']) ? $validated['kategori_label'] : $defaultLabel,
            'harga'          => isset($validated['harga']) && $validated['harga'] !== '' ? (int) $validated['harga'] : 50000,
            'ikon'           => !empty($validated['ikon']) ? $validated['ikon'] : $defaultIcon,
            'badge'          => !empty($validated['badge']) ? $validated['badge'] : $defaultBadge,
        ]);

        return redirect()
            ->route('shift.home')
            ->with('success', "Layanan baru \"{$service->nama}\" (ID #{$service->id}) berhasil ditambahkan ke database!");
    }

    /**
     * EDIT: Menampilkan halaman utama SHIFT dengan form Edit terisi data layanan berdasarkan ID.
     *
     * // WEEK 9 - TASK 02 & TASK 03 (EDIT / READ BY ID)
     */
    public function edit(int $id): RedirectResponse
    {
        $service = Service::findOrFail($id);

        return redirect()->to(route('shift.home', ['edit' => $service->id]) . '#crud-form-section');
    }

    /**
     * UPDATE: Memperbarui data layanan yang sudah ada di database berdasarkan ID.
     *
     * // WEEK 9 - TASK 03 (UPDATE)
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        // WEEK 9 - TASK 02: Mencari layanan berdasarkan ID dengan Service::findOrFail()
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'kategori'       => 'nullable|string|in:moving,cleaning',
            'kategori_label' => 'nullable|string|max:100',
            'harga'          => 'nullable|numeric|min:0',
            'ikon'           => 'nullable|string|max:60',
            'badge'          => 'nullable|string|max:60',
        ]);

        $kategori = $validated['kategori'] ?? $service->kategori ?? 'moving';
        $defaultLabel = ($kategori === 'cleaning') ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik';
        $defaultIcon  = ($kategori === 'cleaning') ? 'cleaning_services' : 'local_shipping';
        $defaultBadge = ($kategori === 'cleaning') ? 'Steril UV-C & Eco-Clean' : 'Armada Siap 24/7';

        // WEEK 9 - TASK 03: Update data layanan ke database
        $service->update([
            'nama'           => $validated['nama'],
            'deskripsi'      => $validated['deskripsi'],
            'kategori'       => $kategori,
            'kategori_label' => !empty($validated['kategori_label']) ? $validated['kategori_label'] : $defaultLabel,
            'harga'          => isset($validated['harga']) && $validated['harga'] !== '' ? (int) $validated['harga'] : (int) $service->harga,
            'ikon'           => !empty($validated['ikon']) ? $validated['ikon'] : $defaultIcon,
            'badge'          => !empty($validated['badge']) ? $validated['badge'] : $defaultBadge,
        ]);

        return redirect()
            ->route('shift.home')
            ->with('success', "Perubahan layanan \"{$service->nama}\" (ID #{$service->id}) berhasil disimpan ke database!");
    }

    /**
     * DELETE: Menghapus data layanan dari tabel 'services' di database berdasarkan ID.
     *
     * // WEEK 9 - TASK 03 (DELETE)
     */
    public function destroy(int $id): RedirectResponse
    {
        $service = Service::findOrFail($id);
        $nama = $service->nama;
        $deletedId = $service->id;

        // WEEK 9 - TASK 03: Hapus record dari database
        $service->delete();

        return redirect()
            ->route('shift.home')
            ->with('success', "Layanan \"{$nama}\" (ID #{$deletedId}) telah dihapus dari database!");
    }

    /**
     * SEED / RESTORE: Memulihkan 6 data layanan default SHIFT ke database.
     */
    public function seedDefaults(): RedirectResponse
    {
        (new ServiceSeeder())->run();

        return redirect()
            ->route('shift.home')
            ->with('success', '6 Layanan standar SHIFT berhasil disinkronkan / dipulihkan ke database!');
    }
}
