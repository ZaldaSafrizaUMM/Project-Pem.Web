<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 & WEEK 12 - MITRA REGISTRATION & PRIVATE FILE STORAGE
 * // WEEK 10 - TASK 01: Move CRUD & Mitra Logic into Controller & Routing
 * // WEEK 12 - TASK 02: Build File Upload & Private Storage (disk 'local')
 * // WEEK 12 - TASK 03: File Validation (required|image|max:2048 & mimes)
 * Mengelola pendaftaran Mitra lengkap ('/daftar-mitra'), validasi ketat berkas
 * upload sebelum store(), penyimpanan berkas KTP & dokumen pendukung ke private
 * storage ('storage/app/private'), preview dokumen khusus Admin, dan penghapusan
 * file fisik saat data dihapus.
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\MitraApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
     * // WEEK 12 - TASK 02: Build File Upload & Private Storage
     * // WEEK 12 - TASK 03: File Validation sebelum proses store()
     * Memvalidasi berkas KTP (wajib gambar, maks. 2048 KB) dan dokumen pendukung
     * (opsional gambar/PDF, maks. 2048 KB) sebelum menyimpan pendaftaran Mitra
     * ke disk privat ('local' -> storage/app/private/dokumen-mitra).
     */
    public function store(Request $request)
    {
        // WEEK 12 - TASK 03: Validasi file upload SEBELUM proses store() dijalankan
        $validated = $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'no_hp'             => 'required|string|max:40',
            'email'             => 'required|email|max:255',
            'domisili'          => 'required|string|max:255',
            'bidang_keahlian'   => 'nullable|string|max:100',
            'armada'            => 'nullable|string|max:100',
            'dokumen_ktp'       => 'required|image|max:2048',
            'dokumen_pendukung' => 'nullable|mimes:jpg,jpeg,png,webp,pdf|max:2048',
            'catatan_pelamar'   => 'nullable|string|max:2000',
        ], [
            // WEEK 12 - TASK 03: Pesan error validasi bahasa Indonesia
            'nama_lengkap.required'      => 'Nama lengkap wajib diisi.',
            'no_hp.required'             => 'Nomor WhatsApp aktif wajib diisi.',
            'email.required'             => 'Alamat email aktif wajib diisi.',
            'email.email'                => 'Format alamat email tidak valid.',
            'domisili.required'          => 'Area operasional / domisili wajib dipilih.',
            'dokumen_ktp.required'       => 'Foto KTP wajib diunggah.',
            'dokumen_ktp.image'          => 'Foto KTP harus berupa file gambar (JPG, PNG, WEBP).',
            'dokumen_ktp.max'            => 'Ukuran file maksimal 2 MB (2048 KB).',
            'dokumen_ktp.uploaded'       => 'Ukuran file maksimal 2 MB (2048 KB).',
            'dokumen_pendukung.mimes'    => 'Dokumen pendukung harus berupa gambar atau PDF.',
            'dokumen_pendukung.max'      => 'Ukuran file maksimal 2 MB (2048 KB).',
            'dokumen_pendukung.uploaded' => 'Ukuran file maksimal 2 MB (2048 KB).',
        ]);

        // =========================================================================
        // WEEK 12 - TASK 02: Simpan file KTP & dokumen pendukung ke PRIVATE storage
        // Menggunakan ->store('dokumen-mitra', 'local') -> storage/app/private/dokumen-mitra
        // =========================================================================
        $ktpFile = $request->file('dokumen_ktp');
        $ktpPath = $ktpFile->store('dokumen-mitra', 'local');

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
                $pendukungPath = $secFile->store('dokumen-mitra', 'local');
                break;
            }
        }

        // Gabungkan detail tambahan dari form lengkap ke dalam catatan_pelamar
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

        // WEEK 12 - TASK 02: Simpan string path relatif hasil store() ke tabel mitra_applications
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
            ->with('success', "Terima kasih, {$application->nama_lengkap}! Berkas pendaftaran Mitra (#REG-SHIFT-" . sprintf('%04d', $application->id) . ") beserta dokumen KTP Anda telah diterima secara aman dan sedang diverifikasi Tim Admin SHIFT.");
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
     * // WEEK 12 - TASK 04: Memvalidasi jenis dokumen ('ktp' / 'pendukung') dan
     * mencari file pada disk privat ('local') dengan fallback ke disk 'public'.
     *
     * @return array{app: MitraApplication, fullPath: string, ext: string, mime: string}
     */
    private function resolveDocumentContext(int $id, string $jenis): array
    {
        if (!session('shift_admin_logged_in')) {
            abort(403, 'Akses ditolak. Dokumen privat Mitra hanya dapat diakses oleh Administrator.');
        }

        // // WEEK 12 - TASK 04: Batasi parameter {jenis} hanya ke 'ktp' atau 'pendukung'
        if (!in_array($jenis, ['ktp', 'pendukung'], true)) {
            abort(404);
        }

        $app  = MitraApplication::findOrFail($id);
        $path = ($jenis === 'ktp') ? $app->dokumen_ktp : $app->dokumen_pendukung;

        if (empty($path)) {
            abort(404, 'Berkas dokumen tidak tersedia.');
        }

        // // WEEK 12 - TASK 04: Cek disk privat ('local') terlebih dahulu, lalu fallback ke disk 'public'
        $disk = null;
        if (Storage::disk('local')->exists($path)) {
            $disk = 'local';
        } elseif (Storage::disk('public')->exists($path)) {
            $disk = 'public';
        } else {
            abort(404, 'Berkas dokumen tidak ditemukan di penyimpanan.');
        }

        $fullPath = Storage::disk($disk)->path($path);
        if (!is_file($fullPath)) {
            abort(404, 'Berkas dokumen tidak ditemukan.');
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

        return [
            'app'      => $app,
            'fullPath' => $fullPath,
            'ext'      => $ext ?: 'bin',
            'mime'     => $mimeMap[$ext] ?? 'application/octet-stream',
        ];
    }

    /**
     * // WEEK 12 - TASK 04: Membuka/menampilkan file dokumen langsung di browser Admin
     * Route: GET /admin/mitra/{id}/dokumen/{jenis} (admin.mitra.dokumen)
     */
    public function showDokumen(int $id, string $jenis)
    {
        $doc = $this->resolveDocumentContext($id, $jenis);

        return response()->file($doc['fullPath'], [
            'Content-Type'  => $doc['mime'],
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    /**
     * // WEEK 12 - TASK 04: Mengunduh file dokumen Mitra khusus Admin
     * Route: GET /admin/mitra/{id}/dokumen/{jenis}/download (admin.mitra.dokumen.download)
     */
    public function downloadDokumen(int $id, string $jenis)
    {
        $doc = $this->resolveDocumentContext($id, $jenis);
        $slugName = Str::slug($doc['app']->nama_lengkap ?: 'pelamar');
        $downloadName = sprintf('%s-%s-mitra-%d.%s', $jenis, $slugName, $doc['app']->id, $doc['ext']);

        return response()->download($doc['fullPath'], $downloadName, [
            'Content-Type'  => $doc['mime'],
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    /**
     * // WEEK 12 - TASK 02: Alias kompatibilitas akses dokumen privat Mitra khusus Administrator
     */
    public function showDocument(int $id, string $type)
    {
        return $this->showDokumen($id, $type);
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
     * // WEEK 12 - TASK 02: Hapus data lamaran Mitra beserta file fisiknya di storage
     * Menghapus file dokumen KTP & dokumen pendukung dari disk 'local' (private)
     * maupun 'public' (data lama) menggunakan Storage::disk(...)->delete(...).
     */
    public function destroy(int $id)
    {
        if (!session('shift_admin_logged_in')) {
            return redirect()->route('login');
        }

        $app  = MitraApplication::findOrFail($id);
        $nama = $app->nama_lengkap;

        // WEEK 12 - TASK 02: Bersihkan file fisik dari storage agar tidak menyisakan file sampah
        $sharedSampleFiles = [
            'dokumen-mitra/sample_ktp.svg',
            'dokumen-mitra/sample_sim.svg',
        ];

        foreach ([$app->dokumen_ktp, $app->dokumen_pendukung] as $filePath) {
            if (empty($filePath) || in_array($filePath, $sharedSampleFiles, true)) {
                continue;
            }

            if (Storage::disk('local')->exists($filePath)) {
                Storage::disk('local')->delete($filePath);
            }

            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
        }

        $app->delete();

        return redirect()->route('admin.mitra.index')
            ->with('success', "Data pelamar mitra \"{$nama}\" beserta berkas dokumennya telah berhasil dihapus.");
    }

    /**
     * Melayani akses file publik dari storage/app/public (tidak pernah mengekspos storage/app/private).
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
