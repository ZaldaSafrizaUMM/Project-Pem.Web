<?php

namespace Tests\Feature;

use App\Models\MitraApplication;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * // WEEK 12 - TASK 04: Feature Test untuk Display & Secure Admin File Access + Audit Akhir
 */
class Week12Task04AdminFileAccessTest extends TestCase
{
    use RefreshDatabase;

    private function tinyValidPngBytes(): string
    {
        return base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='
        );
    }

    private function validPdfBytes(): string
    {
        return "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n";
    }

    private function adminSession(): array
    {
        return [
            'shift_admin_logged_in' => true,
            'shift_admin_email'     => 'admin@shift.id',
            'shift_auth_user'       => [
                'id'    => 999,
                'name'  => 'Administrator SHIFT',
                'email' => 'admin@shift.id',
                'role'  => 'admin',
            ],
        ];
    }

    public function test_guest_and_regular_customer_cannot_access_admin_mitra_documents(): void
    {
        Storage::fake('local');

        $ktpPath = UploadedFile::fake()
            ->createWithContent('ktp-rahasia.png', $this->tinyValidPngBytes())
            ->store('dokumen-mitra', 'local');

        $app = MitraApplication::create([
            'nama_lengkap'    => 'Pelamar Uji Privat',
            'no_hp'           => '081200011122',
            'email'           => 'pelamar.privat@example.com',
            'domisili'        => 'Sleman',
            'bidang_keahlian' => 'Kru Pindahan',
            'armada'          => 'Pick-Up',
            'dokumen_ktp'     => $ktpPath,
            'status'          => 'pending',
        ]);

        // 1. Belum login -> redirect ke /login
        $this->get(route('admin.mitra.dokumen', [$app->id, 'ktp']))
            ->assertStatus(302)
            ->assertRedirect(route('login'));

        $this->get(route('admin.mitra.dokumen.download', [$app->id, 'ktp']))
            ->assertStatus(302)
            ->assertRedirect(route('login'));

        // 2. Login sebagai Pelanggan biasa -> ditolak 403
        $customer = User::create([
            'name'     => 'Pelanggan Biasa',
            'email'    => 'customer.biasa@shift.id',
            'role'     => 'pelanggan',
            'phone'    => '081234560000',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->actingAs($customer)
            ->withSession([
                'shift_auth_user' => [
                    'id'    => $customer->id,
                    'name'  => $customer->name,
                    'email' => $customer->email,
                    'role'  => 'pelanggan',
                ],
            ])
            ->get(route('admin.mitra.dokumen', [$app->id, 'ktp']))
            ->assertStatus(403);

        $this->actingAs($customer)
            ->withSession([
                'shift_auth_user' => [
                    'id'    => $customer->id,
                    'name'  => $customer->name,
                    'email' => $customer->email,
                    'role'  => 'pelanggan',
                ],
            ])
            ->get(route('admin.mitra.dokumen.download', [$app->id, 'ktp']))
            ->assertStatus(403);
    }

    public function test_admin_can_view_and_download_private_and_fallback_public_documents(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        // 1. Upload nyata ke disk 'local' (private): KTP PNG + Pendukung PDF
        $ktpPath = UploadedFile::fake()
            ->createWithContent('ktp-admin-view.png', $this->tinyValidPngBytes())
            ->store('dokumen-mitra', 'local');
        $pdfPath = UploadedFile::fake()
            ->createWithContent('sim-admin-view.pdf', $this->validPdfBytes())
            ->store('dokumen-mitra', 'local');

        $privateApp = MitraApplication::create([
            'nama_lengkap'      => 'Andi Pratama',
            'no_hp'             => '081355566677',
            'email'             => 'andi.pratama@example.com',
            'domisili'          => 'Yogyakarta',
            'bidang_keahlian'   => 'Kru Pindahan',
            'armada'            => 'Pick-Up Box',
            'dokumen_ktp'       => $ktpPath,
            'dokumen_pendukung' => $pdfPath,
            'status'            => 'pending',
        ]);

        // View KTP inline via response()->file()
        $ktpView = $this->withSession($this->adminSession())
            ->get(route('admin.mitra.dokumen', [$privateApp->id, 'ktp']));
        $ktpView->assertStatus(200);
        $ktpView->assertHeader('Content-Type', 'image/png');

        // View PDF Pendukung inline via response()->file()
        $pdfView = $this->withSession($this->adminSession())
            ->get(route('admin.mitra.dokumen', [$privateApp->id, 'pendukung']));
        $pdfView->assertStatus(200);
        $pdfView->assertHeader('Content-Type', 'application/pdf');

        // Download KTP & PDF via response()->download()
        $ktpDownload = $this->withSession($this->adminSession())
            ->get(route('admin.mitra.dokumen.download', [$privateApp->id, 'ktp']));
        $ktpDownload->assertStatus(200);
        $this->assertStringContainsString('attachment;', (string) $ktpDownload->headers->get('Content-Disposition'));

        $pdfDownload = $this->withSession($this->adminSession())
            ->get(route('admin.mitra.dokumen.download', [$privateApp->id, 'pendukung']));
        $pdfDownload->assertStatus(200);
        $this->assertStringContainsString('attachment;', (string) $pdfDownload->headers->get('Content-Disposition'));

        // 2. Uji fallback disk 'public' untuk dokumen lama
        $legacyPath = UploadedFile::fake()
            ->createWithContent('legacy-ktp.png', $this->tinyValidPngBytes())
            ->store('dokumen-mitra', 'public');

        $legacyApp = MitraApplication::create([
            'nama_lengkap'    => 'Pelamar Dokumen Lama',
            'no_hp'           => '081399988877',
            'email'           => 'legacy@example.com',
            'domisili'        => 'Bandung',
            'bidang_keahlian' => 'Cleaner / Bersih-Bersih',
            'armada'          => 'Tidak Ada',
            'dokumen_ktp'     => $legacyPath,
            'status'          => 'pending',
        ]);

        $this->withSession($this->adminSession())
            ->get(route('admin.mitra.dokumen', [$legacyApp->id, 'ktp']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/png');

        // 3. Dokumen pendukung kosong / tidak ada -> 404 rapi
        $this->withSession($this->adminSession())
            ->get(route('admin.mitra.dokumen', [$legacyApp->id, 'pendukung']))
            ->assertStatus(404);

        // 4. Jenis parameter selain ktp/pendukung -> 404
        $this->withSession($this->adminSession())
            ->get('/admin/mitra/' . $privateApp->id . '/dokumen/lainnya')
            ->assertStatus(404);
    }

    public function test_admin_mitra_panel_renders_preview_download_pdf_and_clean_ui(): void
    {
        Storage::fake('local');

        $ktpPath = UploadedFile::fake()
            ->createWithContent('ktp-ui.png', $this->tinyValidPngBytes())
            ->store('dokumen-mitra', 'local');
        $pdfPath = UploadedFile::fake()
            ->createWithContent('pendukung-ui.pdf', $this->validPdfBytes())
            ->store('dokumen-mitra', 'local');

        $withPdf = MitraApplication::create([
            'nama_lengkap'      => 'Siti PDF',
            'no_hp'             => '081211112222',
            'email'             => 'siti.pdf@example.com',
            'domisili'          => 'Jakarta',
            'bidang_keahlian'   => 'Cleaner / Bersih-Bersih',
            'armada'            => 'Tidak Ada',
            'dokumen_ktp'       => $ktpPath,
            'dokumen_pendukung' => $pdfPath,
            'status'            => 'pending',
        ]);

        $withoutPendukung = MitraApplication::create([
            'nama_lengkap'      => 'Joko Tanpa Pendukung',
            'no_hp'             => '081233334444',
            'email'             => 'joko.tanpa@example.com',
            'domisili'          => 'Surabaya',
            'bidang_keahlian'   => 'Kru Pindahan',
            'armada'            => 'Motor',
            'dokumen_ktp'       => $ktpPath,
            'dokumen_pendukung' => null,
            'status'            => 'pending',
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('admin.mitra.index'));

        $response->assertStatus(200);
        $response->assertSee('Lihat Dokumen');
        $response->assertSee(route('admin.mitra.dokumen', [$withPdf->id, 'ktp']), false);
        $response->assertSee(route('admin.mitra.dokumen.download', [$withPdf->id, 'ktp']), false);
        $response->assertSee(route('admin.mitra.dokumen', [$withPdf->id, 'pendukung']), false);
        $response->assertSee(route('admin.mitra.dokumen.download', [$withPdf->id, 'pendukung']), false);
        $response->assertSee('alt="Foto KTP Siti PDF"', false);
        $response->assertSee('Buka di Tab Baru');
        $response->assertSee('Unduh');
        $response->assertSee('<iframe', false);
        $response->assertSee('Dokumen Pendukung Tidak Diunggah');

        // Pastikan tidak ada teks teknis kuliah tampil di browser
        $response->assertDontSee('Week 12');
        $response->assertDontSee('Sprint 10');
        $response->assertDontSee('Task 04');
        $response->assertDontSee('Laravel');
    }

    public function test_existing_shift_features_crud_auth_profile_and_jwt_api_remain_healthy(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Halaman Pelanggan '/'
        $this->get('/')->assertStatus(200)->assertSee('SHIFT');

        // 2. Halaman Login & Register
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);

        // 3. Halaman CRUD Admin Services
        $this->withSession($this->adminSession())
            ->get('/admin/services')
            ->assertStatus(200);

        // 4. Profil & Logout Pelanggan
        $customer = User::where('email', 'pelanggan@shift.id')->firstOrFail();
        $this->actingAs($customer)
            ->get('/profile')
            ->assertStatus(200);
        $this->actingAs($customer)
            ->post('/logout')
            ->assertStatus(302);

        // 5. JWT API (/api/login & /api/services)
        $this->getJson('/api/services')->assertStatus(200);
        $this->postJson('/api/services', [
            'nama'      => 'Tanpa Token',
            'deskripsi' => 'Harus ditolak 401.',
        ])->assertStatus(401);

        $login = $this->postJson('/api/login', [
            'email'    => 'pelanggan@shift.id',
            'password' => 'pelanggan123',
        ]);
        $login->assertStatus(200)->assertJsonStructure(['access_token']);

        $token = (string) $login->json('access_token');
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/services')
            ->assertStatus(200);
    }
}
