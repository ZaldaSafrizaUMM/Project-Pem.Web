<?php

namespace App\Http\Controllers;

use App\Models\MitraApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * // WEEK 13 - SPLIT MITRA PORTAL
 * Portal Pekerja / Mitra Lapangan SHIFT yang dipisah berdasarkan kategori layanan:
 *  - /mitra/pindahan -> khusus Mitra Pindahan (mitra_driver / mitra_helper / Kru Pindahan)
 *  - /mitra/bersih   -> khusus Mitra Bersih-Bersih (mitra_cleaner / Cleaner)
 * Seluruh daftar tugas dibaca langsung dari database Laravel (tabel `shift_records`,
 * koleksi `orders`) sehingga sinkron penuh dengan pemesanan Pelanggan dan Panel Admin.
 */
class MitraPortalController extends Controller
{
    private const STEPS = ['assigned', 'otw', 'working', 'done'];

    private const SEGMENT_TO_CATEGORY = [
        'pindahan' => 'moving',
        'bersih'   => 'cleaning',
    ];

    /**
     * Tentukan kategori portal ('moving' atau 'cleaning') berdasarkan role user / data MitraApplication.
     */
    public static function resolveMitraCategory(array $user): string
    {
        $role = strtolower((string) ($user['role'] ?? ''));

        if (in_array($role, ['mitra_cleaner', 'mitra_bersih', 'cleaner'], true)) {
            return 'cleaning';
        }
        if (in_array($role, ['mitra_driver', 'mitra_helper', 'mitra_pindahan', 'driver', 'helper'], true)) {
            return 'moving';
        }

        // Cek bidang_keahlian di mitra_applications jika role masih umum ('mitra')
        $email = strtolower((string) ($user['email'] ?? ''));
        if ($email !== '') {
            $app = MitraApplication::where('email', $email)->first();
            if ($app) {
                $skill = strtolower((string) $app->bidang_keahlian);
                if ((str_contains($skill, 'clean') || str_contains($skill, 'bersih')) && !str_contains($skill, 'pindah') && !str_contains($skill, 'keduanya')) {
                    return 'cleaning';
                }
            }
        }

        return 'moving';
    }

    /**
     * Normalisasi role mitra menjadi 'mitra_cleaner' atau 'mitra_driver' (kecuali admin).
     */
    public static function normalizeMitraRole(array $user): string
    {
        $role = strtolower((string) ($user['role'] ?? ''));
        if ($role === 'admin') {
            return 'admin';
        }
        if (in_array($role, ['mitra_cleaner', 'mitra_bersih', 'cleaner'], true)) {
            return 'mitra_cleaner';
        }
        if (in_array($role, ['mitra_driver', 'mitra_helper', 'mitra_pindahan'], true)) {
            return $role;
        }
        if ($role === 'mitra') {
            return self::resolveMitraCategory($user) === 'cleaning' ? 'mitra_cleaner' : 'mitra_driver';
        }
        return $role;
    }

    /**
     * Ambil identitas mitra aktif dari sesi Laravel atau Bearer JWT token.
     */
    private function resolveMitra(Request $request): ?array
    {
        $su = session('shift_auth_user');
        if (is_array($su) && $this->isMitraOrAdminRole((string) ($su['role'] ?? ''))) {
            $su['role'] = self::normalizeMitraRole($su);
            return $su;
        }

        // Fallback: token Bearer JWT yang sedang aktif
        $bearer = $request->bearerToken();
        if ($bearer && substr_count($bearer, '.') === 2) {
            try {
                $u = auth('api')->user();
                if ($u && $this->isMitraOrAdminRole((string) $u->role)) {
                    $mapped = [
                        'id'    => $u->id,
                        'name'  => $u->name,
                        'email' => $u->email,
                        'phone' => $u->phone,
                        'role'  => strtolower((string) $u->role),
                    ];
                    $mapped['role'] = self::normalizeMitraRole($mapped);
                    return $mapped;
                }
            } catch (\Throwable $e) {
                return null;
            }
        }

        return null;
    }

    private function isMitraOrAdminRole(string $role): bool
    {
        $r = strtolower($role);
        return $r === 'admin' || str_starts_with($r, 'mitra');
    }

    private function canAccessCategory(array $mitra, string $category): bool
    {
        if (strtolower((string) ($mitra['role'] ?? '')) === 'admin') {
            return true;
        }
        return self::resolveMitraCategory($mitra) === $category;
    }

    private function portalRouteForCategory(string $category): string
    {
        return $category === 'cleaning' ? 'mitra.bersih' : 'mitra.pindahan';
    }

    /**
     * Normalisasi kategori pesanan dari row JSON database ('moving' atau 'cleaning').
     */
    private function normalizeOrderCategory(array $row): string
    {
        $raw = strtolower((string) ($row['kategori_layanan'] ?? $row['serviceCategory'] ?? $row['type'] ?? $row['service_name'] ?? $row['serviceName'] ?? ''));
        if (str_contains($raw, 'clean') || str_contains($raw, 'bersih') || str_contains($raw, 'sanitasi')) {
            return 'cleaning';
        }
        return 'moving';
    }

    /**
     * Mapping status_pesanan database <-> langkah alur kerja portal mitra.
     */
    private function dbStatusToPortalStep(string $statusPesanan): string
    {
        $st = strtolower(trim($statusPesanan));
        return match ($st) {
            'menuju_lokasi', 'otw'                       => 'otw',
            'sedang_dikerjakan', 'dikerjakan', 'working' => 'working',
            'selesai', 'completed', 'done'               => 'done',
            default                                      => 'assigned',
        };
    }

    private function portalStepToDbStatus(string $step): string
    {
        return match ($step) {
            'otw'     => 'menuju_lokasi',
            'working' => 'sedang_dikerjakan',
            'done'    => 'selesai',
            default   => 'diproses',
        };
    }

    private function isOnlineForMitra(array $mitra, string $category): bool
    {
        $sessionKey = "shift_mitra_online_{$category}";
        if (session()->has($sessionKey)) {
            return (bool) session($sessionKey);
        }

        $email = strtolower((string) ($mitra['email'] ?? ''));
        if ($email !== '') {
            $app = MitraApplication::where('email', $email)->first();
            if ($app) {
                $avail = strtolower((string) ($app->status_ketersediaan ?? ''));
                return str_contains($avail, 'online') || str_contains($avail, 'tersedia') || str_contains($avail, 'bertugas');
            }
        }

        return false;
    }

    /**
     * Ambil daftar pesanan nyata dari tabel `shift_records` (koleksi `orders`) yang difilter ketat sesuai kategori.
     */
    private function fetchOrdersForCategory(array $mitra, string $category): array
    {
        $records = DB::table('shift_records')
            ->where('collection', 'orders')
            ->orderByDesc('id')
            ->get();

        $tasks = [];
        foreach ($records as $rec) {
            $row = json_decode($rec->data, true);
            if (!is_array($row)) {
                continue;
            }

            // Filter ketat: hanya pesanan yang kategorinya cocok (moving vs cleaning)
            $orderCategory = $this->normalizeOrderCategory($row);
            if ($orderCategory !== $category) {
                continue;
            }

            $rawStatus = strtolower((string) ($row['status_pesanan'] ?? $row['status'] ?? 'diproses'));
            if (in_array($rawStatus, ['dibatalkan', 'cancelled'], true)) {
                continue;
            }

            $step = $this->dbStatusToPortalStep($rawStatus);
            $ticket = (string) ($row['nomor_tiket'] ?? $row['orderId'] ?? ('#SHF-' . $rec->id));
            if ($ticket !== '' && !str_starts_with($ticket, '#')) {
                $ticket = '#' . $ticket;
            }

            $pickup = trim((string) ($row['pickup_address'] ?? $row['pickupAddress'] ?? $row['address'] ?? 'Lokasi belum diisi'));
            $dropoff = $category === 'moving'
                ? trim((string) ($row['dropoff_address'] ?? $row['dropoffAddress'] ?? ''))
                : '';

            // Info lantai/tangga/lift untuk pindahan, atau info ruangan/paket untuk bersih-bersih
            if ($category === 'moving') {
                $floorInfo = trim((string) ($row['floor_info'] ?? ''));
                if ($floorInfo === '') {
                    $pFloor = $row['pickupFloor'] ?? $row['pickup_floor'] ?? null;
                    $pFac   = $row['pickupFacility'] ?? $row['pickup_facility'] ?? null;
                    $dFloor = $row['dropoffFloor'] ?? $row['dropoff_floor'] ?? null;
                    $dFac   = $row['dropoffFacility'] ?? $row['dropoff_facility'] ?? null;
                    $parts  = [];
                    if ($pFloor) {
                        $parts[] = 'Asal Lt. ' . $pFloor . ($pFac ? ' (' . ucfirst((string) $pFac) . ')' : '');
                    }
                    if ($dFloor) {
                        $parts[] = 'Tujuan Lt. ' . $dFloor . ($dFac ? ' (' . ucfirst((string) $dFac) . ')' : '');
                    }
                    $vehicle = trim((string) ($row['vehicle_name'] ?? $row['vehicleName'] ?? ''));
                    if ($vehicle !== '') {
                        $parts[] = 'Armada: ' . $vehicle;
                    }
                    $floorInfo = count($parts) > 0 ? implode(' • ', $parts) : 'Akses lokasi standar (konfirmasi saat tiba)';
                }
            } else {
                $floorInfo = trim((string) ($row['room_info'] ?? ''));
                if ($floorInfo === '') {
                    $parts = [];
                    $pkg   = trim((string) ($row['package_label'] ?? $row['packageLabel'] ?? $row['paket_layanan'] ?? ''));
                    $stain = trim((string) ($row['stain_level'] ?? $row['stainLevel'] ?? $row['tingkat_kerak'] ?? ''));
                    if ($pkg !== '') {
                        $parts[] = $pkg;
                    }
                    if ($stain !== '') {
                        $parts[] = $stain;
                    }
                    $addons = $row['addons'] ?? $row['addonsList'] ?? [];
                    if (is_array($addons) && count($addons) > 0) {
                        $parts[] = 'Tambahan: ' . implode(', ', $addons);
                    }
                    $floorInfo = count($parts) > 0 ? implode(' • ', $parts) : 'Paket Deep Cleaning & Sanitasi Standar';
                }
            }

            $schedule = trim((string) ($row['schedule'] ?? ''));
            if ($schedule === '') {
                $datePart = trim((string) ($row['pickupDate'] ?? $row['cleanDate'] ?? 'Hari ini'));
                $timePart = trim((string) ($row['pickupTime'] ?? $row['cleanTime'] ?? ''));
                $schedule = trim($datePart . ($timePart !== '' ? ', ' . $timePart : ''));
            }

            $layananDefault = $category === 'moving' ? 'Pindahan Barang Kos / Rumah' : 'Deep Cleaning & Sanitasi Hunian';
            $layanan = trim((string) ($row['service_name'] ?? $row['serviceName'] ?? $layananDefault));
            $customerName = trim((string) ($row['customer_name'] ?? $row['customerName'] ?? 'Pelanggan SHIFT'));
            $customerPhone = trim((string) ($row['customer_phone'] ?? $row['customerPhone'] ?? '081234567890'));
            $tarif = (int) ($row['total_biaya'] ?? $row['totalPrice'] ?? 0);
            $notes = trim((string) ($row['notes'] ?? ''));
            $paymentStatus = $rawStatus === 'menunggu_pembayaran' ? 'Menunggu Pembayaran' : 'Terverifikasi';

            $tasks[] = [
                'id'             => (int) $rec->id,
                'tiket'          => $ticket,
                'kategori'       => $category,
                'layanan'        => $layanan,
                'pelanggan'      => $customerName,
                'telepon'        => $customerPhone,
                'asal'           => $pickup,
                'tujuan'         => $dropoff,
                'info_lokasi'    => $floorInfo,
                'catatan'        => $notes,
                'jadwal'         => $schedule !== '' ? $schedule : 'Hari ini',
                'tarif'          => $tarif,
                'status'         => $step,
                'status_db'      => $rawStatus,
                'status_bayar'   => $paymentStatus,
                'mitra_assigned' => (string) ($row['mitra_name'] ?? $row['mitraName'] ?? ''),
                'bukti_foto'     => $row['bukti_foto'] ?? null,
            ];
        }

        return $tasks;
    }

    private function buildPayload(array $mitra, string $category): array
    {
        $tasks = $this->fetchOrdersForCategory($mitra, $category);
        $done  = array_filter($tasks, fn ($t) => $t['status'] === 'done');
        $earn  = array_sum(array_map(fn ($t) => (int) $t['tarif'], $done));
        $est   = array_sum(array_map(fn ($t) => (int) $t['tarif'], $tasks));

        return [
            'category' => $category,
            'online'   => $this->isOnlineForMitra($mitra, $category),
            'tasks'    => array_values($tasks),
            'summary'  => [
                'total'          => count($tasks),
                'selesai'        => count($done),
                'aktif'          => count(array_filter($tasks, fn ($t) => in_array($t['status'], ['otw', 'working'], true))),
                'pendapatan'     => $earn,
                'estimasi_total' => $est,
            ],
        ];
    }

    private function deny(string $msg = 'Sesi tidak valid. Silakan masuk kembali.', int $status = 401): JsonResponse
    {
        return response()->json(['message' => $msg], $status);
    }

    // ----------------------------------------------------------------- HALAMAN
    /**
     * Smart redirect /mitra/portal -> langsung ke /mitra/pindahan atau /mitra/bersih sesuai role.
     */
    public function redirectPortal(Request $request)
    {
        $mitra = $this->resolveMitra($request);
        if (!$mitra) {
            return redirect()->route('login')->with('error', 'Silakan masuk sebagai mitra untuk membuka Portal Mitra.');
        }

        $category = self::resolveMitraCategory($mitra);
        return redirect()->route($this->portalRouteForCategory($category));
    }

    /**
     * Halaman khusus Mitra Pindahan (/mitra/pindahan).
     */
    public function pindahan(Request $request)
    {
        return $this->renderCategoryPortal($request, 'moving', 'mitra.pindahan');
    }

    /**
     * Halaman khusus Mitra Bersih-Bersih (/mitra/bersih).
     */
    public function bersih(Request $request)
    {
        return $this->renderCategoryPortal($request, 'cleaning', 'mitra.bersih');
    }

    private function renderCategoryPortal(Request $request, string $category, string $viewName)
    {
        $mitra = $this->resolveMitra($request);
        if (!$mitra) {
            return redirect()->route('login')->with('error', 'Silakan masuk sebagai mitra untuk membuka Portal Mitra.');
        }

        if (!$this->canAccessCategory($mitra, $category)) {
            $ownCat = self::resolveMitraCategory($mitra);
            return redirect()->route($this->portalRouteForCategory($ownCat))
                ->with('info', 'Anda dialihkan ke portal yang sesuai dengan bidang keahlian Anda.');
        }

        $app = MitraApplication::where('email', strtolower((string) ($mitra['email'] ?? '')))->first();

        return view($viewName, [
            'mitra'   => $mitra,
            'armada'  => $app->armada ?? null,
            'isAdmin' => strtolower((string) ($mitra['role'] ?? '')) === 'admin',
            'initial' => $this->buildPayload($mitra, $category),
        ]);
    }

    // ------------------------------------------------------------- JSON API
    public function data(Request $request, string $segment): JsonResponse
    {
        $category = self::SEGMENT_TO_CATEGORY[$segment] ?? null;
        if (!$category) {
            return $this->deny('Kategori portal tidak dikenal.', 404);
        }

        $mitra = $this->resolveMitra($request);
        if (!$mitra) {
            return $this->deny();
        }
        if (!$this->canAccessCategory($mitra, $category)) {
            return $this->deny('Akun Anda tidak memiliki akses ke kategori tugas ini.', 403);
        }

        return response()->json(['data' => $this->buildPayload($mitra, $category)]);
    }

    public function toggleOnline(Request $request, string $segment): JsonResponse
    {
        $category = self::SEGMENT_TO_CATEGORY[$segment] ?? null;
        if (!$category) {
            return $this->deny('Kategori portal tidak dikenal.', 404);
        }

        $mitra = $this->resolveMitra($request);
        if (!$mitra) {
            return $this->deny();
        }
        if (!$this->canAccessCategory($mitra, $category)) {
            return $this->deny('Akun Anda tidak memiliki akses ke kategori tugas ini.', 403);
        }

        $current = $this->isOnlineForMitra($mitra, $category);
        $next    = $request->has('online') ? $request->boolean('online') : !$current;

        session(["shift_mitra_online_{$category}" => $next]);

        // Sinkronkan status ketersediaan ke tabel mitra_applications (untuk Panel Admin)
        $email = strtolower((string) ($mitra['email'] ?? ''));
        if ($email !== '') {
            MitraApplication::where('email', $email)->update([
                'status_ketersediaan' => $next ? 'Online / Tersedia' : 'Nonaktif',
            ]);
        }

        return response()->json([
            'message' => $next ? 'Status Anda sekarang Online. Siap menerima tugas.' : 'Status Anda sekarang Offline.',
            'data'    => $this->buildPayload($mitra, $category),
        ]);
    }

    public function advance(Request $request, string $segment, int $id): JsonResponse
    {
        $category = self::SEGMENT_TO_CATEGORY[$segment] ?? null;
        if (!$category) {
            return $this->deny('Kategori portal tidak dikenal.', 404);
        }

        $mitra = $this->resolveMitra($request);
        if (!$mitra) {
            return $this->deny();
        }
        if (!$this->canAccessCategory($mitra, $category)) {
            return $this->deny('Akun Anda tidak memiliki akses ke kategori tugas ini.', 403);
        }

        if (!$this->isOnlineForMitra($mitra, $category)) {
            return response()->json(['message' => 'Aktifkan status Online terlebih dahulu sebelum memproses tugas.'], 422);
        }

        $rec = DB::table('shift_records')
            ->where('id', $id)
            ->where('collection', 'orders')
            ->first();

        if (!$rec) {
            return response()->json(['message' => 'Pesanan tidak ditemukan di database.'], 404);
        }

        $row = json_decode($rec->data, true);
        if (!is_array($row)) {
            return response()->json(['message' => 'Data pesanan tidak valid.'], 422);
        }

        // Pastikan kategori pesanan benar-benar cocok dengan portal mitra ini
        if ($this->normalizeOrderCategory($row) !== $category) {
            return response()->json(['message' => 'Pesanan ini bukan termasuk kategori tugas Anda.'], 403);
        }

        $currentStep = $this->dbStatusToPortalStep((string) ($row['status_pesanan'] ?? $row['status'] ?? 'diproses'));
        $idx = array_search($currentStep, self::STEPS, true);
        if ($idx === false || $idx >= count(self::STEPS) - 1) {
            return response()->json(['message' => 'Tugas ini sudah selesai dituntaskan.'], 422);
        }

        // Langkah terakhir wajib melampirkan foto bukti pekerjaan
        $nextStep = self::STEPS[$idx + 1];
        if ($currentStep === 'working') {
            $request->validate(
                ['foto' => 'required|image|max:4096'],
                [
                    'foto.required' => 'Unggah foto bukti pekerjaan terlebih dahulu sebelum menyelesaikan tugas.',
                    'foto.image'    => 'File bukti harus berupa gambar (JPG/PNG/WEBP).',
                    'foto.max'      => 'Ukuran foto maksimal 4 MB.',
                ]
            );
            $row['bukti_foto'] = $request->file('foto')->store('bukti-tugas', 'local');
            $row['completed_at'] = now()->toIso8601String();
        }

        $newDbStatus = $this->portalStepToDbStatus($nextStep);
        $row['status_pesanan'] = $newDbStatus;
        $row['status'] = match ($nextStep) {
            'otw'     => 'Mitra Meluncur OTW',
            'working' => 'Sedang Dikerjakan',
            'done'    => 'Selesai Tuntas',
            default   => 'Diproses',
        };
        $row['mitra_id']   = $mitra['id'];
        $row['mitra_name'] = $mitra['name'];
        $row['mitraName']  = $mitra['name'];
        $row['updated_at'] = now()->toIso8601String();

        DB::table('shift_records')->where('id', $rec->id)->update([
            'data'       => json_encode($row),
            'updated_at' => now(),
        ]);

        // Perbarui status ketersediaan mitra di tabel mitra_applications
        $email = strtolower((string) ($mitra['email'] ?? ''));
        if ($email !== '') {
            MitraApplication::where('email', $email)->update([
                'status_ketersediaan' => in_array($nextStep, ['otw', 'working'], true) ? 'Sedang Bertugas' : 'Online / Tersedia',
            ]);
        }

        $msg = [
            'otw'     => 'Status diperbarui: Anda sedang meluncur ke lokasi (OTW).',
            'working' => 'Status diperbarui: Pekerjaan dimulai. Semangat!',
            'done'    => 'Tugas selesai & foto bukti tersimpan. Terima kasih!',
        ][$nextStep];

        return response()->json([
            'message' => $msg,
            'data'    => $this->buildPayload($mitra, $category),
        ]);
    }
}
