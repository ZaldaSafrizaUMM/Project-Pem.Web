<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 - ADMIN COMMAND CENTER OPERATIONAL CONTROLLER (SHIFT)
 * // WEEK 10 - TASK 01: Move Operational Routes into Controller & Routing
 * Mengelola menu operasional Admin Command Center: Pesanan & Live Dispatch,
 * Mitra Aktif & Armada, Keuangan QRIS & Promo, serta Ulasan & Komplain.
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\MitraApplication;
use Illuminate\Http\Request;

class AdminCommandCenterController extends Controller
{
    private function defaultOrders(): array
    {
        return [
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
    }

    private function defaultPayments(): array
    {
        return [
            ['id' => 1, 'trx_id' => 'QRIS-20261129-01', 'ticket' => '#SHF-90412', 'customer' => 'Dimas Pratama', 'service' => 'Pindahan Kos & Rumah', 'method' => 'QRIS Bank Indonesia', 'amount' => 'Rp 145.000', 'time' => '10:02 WIB', 'status' => 'Lunas'],
            ['id' => 2, 'trx_id' => 'QRIS-20261129-02', 'ticket' => '#SHF-90418', 'customer' => 'Nadia Putri Maharani', 'service' => 'Deep Cleaning UV-C', 'method' => 'QRIS Bank Indonesia', 'amount' => 'Rp 135.000', 'time' => '13:31 WIB', 'status' => 'Lunas'],
            ['id' => 3, 'trx_id' => 'QRIS-20261129-03', 'ticket' => '#SHF-90425', 'customer' => 'Keluarga Hendrawan', 'service' => 'Paket Pindahan All-Inclusive', 'method' => 'QRIS / Virtual Account', 'amount' => 'Rp 385.000', 'time' => '14:55 WIB', 'status' => 'Menunggu'],
            ['id' => 4, 'trx_id' => 'QRIS-20261128-19', 'ticket' => '#SHF-90350', 'customer' => 'Rendra Kurniawan', 'service' => 'Sanitasi & Pest Control', 'method' => 'QRIS Bank Indonesia', 'amount' => 'Rp 125.000', 'time' => 'Kemarin', 'status' => 'Kadaluarsa'],
        ];
    }

    private function defaultPromos(): array
    {
        return [
            ['code' => 'SHIFTHEMAT15', 'discount' => 'Potongan 15% Pemesanan Online (Maks. Rp 35.000)', 'status' => 'Aktif'],
            ['code' => 'PINDAHKOS20', 'discount' => 'Diskon Rp 20.000 Khusus Pindahan Kamar Kos Mahasiswa', 'status' => 'Aktif'],
            ['code' => 'CLEANUV25', 'discount' => 'Diskon Rp 25.000 Paket Deep Cleaning + UV-C Sterilisasi', 'status' => 'Aktif'],
        ];
    }

    private function defaultComplaints(): array
    {
        return [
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
    }

    private function defaultReviews(): array
    {
        return [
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
    }

    public function orders()
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $orders = session('shift_admin_orders', $this->defaultOrders());
        $approvedMitras = MitraApplication::where('status', 'disetujui')->orderBy('nama_lengkap')->get();

        return view('admin.orders', [
            'orders'         => $orders,
            'approvedMitras' => $approvedMitras,
        ]);
    }

    public function updateOrder(Request $request, int $id)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $orders = session('shift_admin_orders', $this->defaultOrders());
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

        return redirect()->route('admin.orders.index')
            ->with('success', "Pesanan {$updatedTicket} berhasil diperbarui (Mitra: {$request->input('mitra')}, Status: {$request->input('status')}).");
    }

    public function staff()
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $approvedMitras = MitraApplication::where('status', 'disetujui')->latest()->get();

        return view('admin.staff', [
            'approvedMitras' => $approvedMitras,
        ]);
    }

    public function updateStaffAvailability(Request $request, int $id)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $mitra = MitraApplication::findOrFail($id);
        $statusKetersediaan = (string) $request->input('status_ketersediaan', 'Online / Tersedia');

        $mitra->update([
            'status_ketersediaan' => $statusKetersediaan,
        ]);

        return redirect()->route('admin.staff.index')
            ->with('success', "Status ketersediaan mitra \"{$mitra->nama_lengkap}\" diperbarui menjadi: {$statusKetersediaan}.");
    }

    public function finance()
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        return view('admin.finance', [
            'payments' => session('shift_admin_payments', $this->defaultPayments()),
            'promos'   => session('shift_admin_promos', $this->defaultPromos()),
        ]);
    }

    public function verifyPayment(int $id)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $payments = session('shift_admin_payments', $this->defaultPayments());
        foreach ($payments as &$p) {
            if ((int) $p['id'] === $id) {
                $p['status'] = 'Lunas';
                break;
            }
        }
        session(['shift_admin_payments' => $payments]);

        return redirect()->route('admin.finance.index')
            ->with('success', "Status transaksi pembayaran #{$id} berhasil diverifikasi menjadi LUNAS.");
    }

    public function storePromo(Request $request)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $code     = strtoupper(trim((string) $request->input('code', 'SHIFTPROMO')));
        $discount = trim((string) $request->input('discount', 'Diskon Spesial Pelanggan SHIFT'));

        $promos = session('shift_admin_promos', $this->defaultPromos());
        array_unshift($promos, [
            'code'     => $code,
            'discount' => $discount,
            'status'   => 'Aktif',
        ]);
        session(['shift_admin_promos' => $promos]);

        return redirect()->route('admin.finance.index')
            ->with('success', "Kode promo baru \"{$code}\" berhasil ditambahkan.");
    }

    public function feedback()
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        return view('admin.feedback', [
            'complaints' => session('shift_admin_complaints', $this->defaultComplaints()),
            'reviews'    => $this->defaultReviews(),
        ]);
    }

    public function resolveComplaint(int $id)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $complaints = session('shift_admin_complaints', $this->defaultComplaints());
        $resolvedTicket = '';
        foreach ($complaints as &$c) {
            if ((int) $c['id'] === $id) {
                $c['status'] = 'Selesai Ditangani';
                $resolvedTicket = $c['ticket'];
                break;
            }
        }
        session(['shift_admin_complaints' => $complaints]);

        return redirect()->route('admin.feedback.index')
            ->with('success', "Tiket komplain {$resolvedTicket} berhasil ditandai sebagai SELESAI DITANGANI.");
    }
}

