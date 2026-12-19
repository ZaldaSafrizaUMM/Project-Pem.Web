<?php
/*
 * =========================================================================
 * // WEEK 10 - TASK 03: BUILD RESTFUL API CONTROLLER (SHIFT PLATFORM)
 * // WEEK 11 - TASK 02: PROTECT SERVICE API WITH JWT MIDDLEWARE (auth:api)
 * // WEEK 13 - TASK 02: PUBLIC READ (/api/services & /api/services/{id}) FOR FETCH API
 * Menyediakan 5 endpoint CRUD RESTful API berbasis JSON untuk resource
 * layanan SHIFT menggunakan Eloquent Model Service.
 * Endpoint GET bersifat publik untuk katalog frontend, sedangkan POST/PUT/DELETE
 * tetap diproteksi dengan middleware auth:api (JWT).
 * =========================================================================
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service; // WEEK 10 - TASK 03: Import Eloquent Model Service
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceApiController extends Controller
{
    /**
     * // WEEK 10 - TASK 03: Aturan validasi payload JSON API Layanan SHIFT
     *
     * @return array<string, mixed>
     */
    private function validationRules(): array
    {
        return [
            'nama'           => ['required', 'string', 'max:100'],
            'deskripsi'      => ['required', 'string'],
            'kategori'       => ['nullable', 'string', 'in:moving,cleaning'],
            'kategori_label' => ['nullable', 'string', 'max:100'],
            'harga'          => ['nullable', 'numeric', 'min:0'],
            'ikon'           => ['nullable', 'string', 'max:60'],
            'badge'          => ['nullable', 'string', 'max:60'],
            'fitur'          => ['nullable', 'string'],
        ];
    }

    /**
     * // WEEK 10 - TASK 03: Pesan error validasi JSON yang jelas
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'nama.required'      => 'Nama layanan wajib diisi.',
            'nama.string'        => 'Nama layanan harus berupa teks.',
            'nama.max'           => 'Nama layanan maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi layanan wajib diisi.',
            'deskripsi.string'   => 'Deskripsi layanan harus berupa teks.',
            'kategori.in'        => 'Kategori layanan harus berupa moving atau cleaning.',
            'harga.numeric'      => 'Harga layanan harus berupa angka.',
            'harga.min'          => 'Harga layanan tidak boleh bernilai negatif.',
        ];
    }

    /**
     * // WEEK 10 - TASK 03: Normalisasi payload layanan dengan nilai default SHIFT yang konsisten
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildServicePayload(array $validated, ?Service $existing = null): array
    {
        $kategori     = $validated['kategori'] ?? $existing?->kategori ?? 'moving';
        $isCleaning   = $kategori === 'cleaning';
        $defaultLabel = $isCleaning ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik';
        $defaultIcon  = $isCleaning ? 'cleaning_services' : 'local_shipping';
        $defaultBadge = $isCleaning ? 'Steril UV-C & Eco-Clean' : 'Armada Siap 24/7';

        return [
            'nama'           => $validated['nama'],
            'deskripsi'      => $validated['deskripsi'],
            'kategori'       => $kategori,
            'kategori_label' => !empty($validated['kategori_label'])
                ? $validated['kategori_label']
                : ($existing?->kategori_label ?: $defaultLabel),
            'harga'          => isset($validated['harga']) && $validated['harga'] !== ''
                ? (int) $validated['harga']
                : ($existing !== null ? (int) $existing->harga : 50000),
            'ikon'           => !empty($validated['ikon'])
                ? $validated['ikon']
                : ($existing?->ikon ?: $defaultIcon),
            'badge'          => !empty($validated['badge'])
                ? $validated['badge']
                : ($existing?->badge ?: $defaultBadge),
            'fitur'          => array_key_exists('fitur', $validated)
                ? $validated['fitur']
                : $existing?->fitur,
        ];
    }

    /**
     * // WEEK 10 - TASK 03 & WEEK 13 - TASK 02: GET /api/services
     * Mengambil seluruh data layanan SHIFT dari database (mendukung filter ?category=moving|cleaning) -> Status 200 OK.
     */
    public function index(Request $request): JsonResponse
    {
        $category = strtolower(trim((string) $request->query('category', 'all')));

        $services = in_array($category, ['moving', 'cleaning'], true)
            ? Service::where('kategori', $category)->get()
            : Service::all();

        return response()->json([
            'data' => $services,
        ], 200);
    }

    /**
     * // WEEK 10 - TASK 03: POST /api/services
     * Menyimpan data layanan baru ke database -> Status 201 Created (atau 422 jika validasi gagal).
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make(
            $request->all(),
            $this->validationRules(),
            $this->validationMessages()
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $service = Service::create($this->buildServicePayload($validated));

        return response()->json([
            'message' => 'Layanan berhasil ditambahkan.',
            'data'    => $service,
        ], 201);
    }

    /**
     * // WEEK 10 - TASK 03: GET /api/services/{id}
     * Mengambil detail 1 layanan berdasarkan ID -> Status 200 OK (atau 404 jika tidak ditemukan).
     */
    public function show(string $id): JsonResponse
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Layanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'data' => $service,
        ], 200);
    }

    /**
     * // WEEK 10 - TASK 03: PUT/PATCH /api/services/{id}
     * Memperbarui data layanan berdasarkan ID -> Status 200 OK (404 jika tidak ada, 422 jika gagal validasi).
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Layanan tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make(
            $request->all(),
            $this->validationRules(),
            $this->validationMessages()
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $service->update($this->buildServicePayload($validated, $service));

        return response()->json([
            'message' => 'Layanan berhasil diperbarui.',
            'data'    => $service->fresh(),
        ], 200);
    }

    /**
     * // WEEK 10 - TASK 03: DELETE /api/services/{id}
     * Menghapus data layanan berdasarkan ID -> Status 200 OK (atau 404 jika tidak ditemukan).
     */
    public function destroy(string $id): JsonResponse
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Layanan tidak ditemukan.',
            ], 404);
        }

        $service->delete();

        return response()->json([
            'message' => 'Layanan berhasil dihapus.',
        ], 200);
    }
}
