<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 - MITRA REGISTRATION & VERIFICATION CONTROLLER (SHIFT)
 * // WEEK 10 - TASK 01: Move CRUD & Mitra Logic into Controller & Routing
 * Mengelola pendaftaran Mitra lengkap ('/daftar-mitra'), penyimpanan berkas
 * KTP & dokumen pendukung, serta verifikasi Mitra di Panel Admin ('/admin/mitra').
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\MitraApplication;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    /**
     * Menampilkan halaman form pendaftaran Mitra lengkap ('/daftar-mitra').
     */
    public function create()
    {
        return view('daftar-mitra');
    }

    /**
     * Menyimpan pendaftaran Mitra baru beserta unggahan KTP dan dokumen pendukung.
     */
    public function store(Request $request)
    {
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
        $ktpExt  = strtolower($ktpFile->getClientOriginalExtension() ?: 'png');
        $ktpPath = $ktpFile->storeAs('dokumen-mitra', 'ktp_' . time() . '_' . uniqid() . '.' . $ktpExt, 'public');

        // 2. Simpan file Dokumen Pendukung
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
                $secExt  = strtolower($secFile->getClientOriginalExtension() ?: 'png');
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
        $bidang  = $validated['bidang_keahlian'] ?? 'Kru Pindahan';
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

        // Otomatis loginkan pendaftar Mitra ke sesi aktif Laravel
        session([
            'shift_auth_user' => [
                'id'     => $application->id,
                'name'   => $application->nama_lengkap,
                'email'  => $application->email,
                'phone'  => $application->no_hp,
                'role'   => 'mitra',
                'status' => $application->status,
            ],
        ]);

        return redirect()->route('mitra.register.form')
            ->with('success', "Terima kasih, {$application->nama_lengkap}! Berkas pendaftaran Mitra (#REG-SHIFT-" . sprintf('%04d', $application->id) . ") beserta dokumen KTP Anda telah diterima dan sedang diverifikasi Tim Admin SHIFT.");
    }

    /**
     * Menampilkan daftar pendaftar Mitra & dokumennya di Panel Admin ('/admin/mitra').
     */
    public function adminIndex()
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $applications = MitraApplication::latest()->get();

        return view('admin.mitra', [
            'applications' => $applications,
        ]);
    }

    /**
     * Memperbarui status verifikasi Mitra (pending, disetujui, ditolak).
     */
    public function updateStatus(Request $request, int $id)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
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

        return redirect()->route('admin.mitra.index')
            ->with('success', "Status lamaran mitra \"{$app->nama_lengkap}\" berhasil diperbarui menjadi {$label}{$extra}");
    }

    /**
     * Menghapus data lamaran Mitra dari database.
     */
    public function destroy(int $id)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $app  = MitraApplication::findOrFail($id);
        $nama = $app->nama_lengkap;
        $app->delete();

        return redirect()->route('admin.mitra.index')
            ->with('success', "Data pelamar mitra \"{$nama}\" telah dihapus.");
    }

    /**
     * Melayani akses file dokumen Mitra dari storage/app/public.
     */
    public function serveStorageFile(string $path)
    {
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
        return response(file_get_contents($fullPath), 200, $headers);
    }
}

