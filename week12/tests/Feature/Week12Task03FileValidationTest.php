<?php

namespace Tests\Feature;

use App\Models\MitraApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Week12Task03FileValidationTest extends TestCase
{
    use RefreshDatabase;

    private function validBasePayload(): array
    {
        return [
            'nama_lengkap'       => 'Budi Santoso',
            'nik'                => '3404071205950001',
            'no_hp'              => '081234567890',
            'email'              => 'budi.mitra@example.com',
            'jenis_sim'          => 'SIM B1',
            'domisili'           => 'Bandung Raya',
            'bidang_keahlian'    => 'Kru Pindahan',
            'sub_role'           => 'driver',
            'armada'             => 'Pick-Up Box',
            'plat_armada'        => 'D 1234 ABC - Gran Max Box',
            'kepemilikan_armada' => 'Sewa / Rental',
            'catatan_pelamar'    => 'Berpengalaman 4 tahun pindahan rumah dan kantor.',
        ];
    }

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

    public function test_scenario_01_missing_ktp_file_rejected_and_old_inputs_preserved(): void
    {
        Storage::fake('local');

        $payload = $this->validBasePayload();

        $response = $this->from('/daftar-mitra')
            ->post('/daftar-mitra', $payload);

        $response->assertStatus(302);
        $response->assertRedirect('/daftar-mitra');
        $response->assertSessionHasErrors([
            'dokumen_ktp' => 'Foto KTP wajib diunggah.',
        ]);

        $this->assertDatabaseCount('mitra_applications', 0);
        $this->assertEmpty(Storage::disk('local')->allFiles('dokumen-mitra'));

        // Pastikan halaman form menampilkan pesan error & mempertahankan isian old(...)
        $followResponse = $this->followingRedirects()
            ->from('/daftar-mitra')
            ->post('/daftar-mitra', $payload);

        $followResponse->assertOk();
        $followResponse->assertSee('Foto KTP wajib diunggah.');
        $followResponse->assertSee('Budi Santoso');
        $followResponse->assertSee('3404071205950001');
        $followResponse->assertSee('081234567890');
        $followResponse->assertSee('budi.mitra@example.com');
        $followResponse->assertSee('D 1234 ABC - Gran Max Box');
        $followResponse->assertSee('Berpengalaman 4 tahun pindahan rumah dan kantor.');
        $followResponse->assertDontSee('WEEK 12 - TASK 03');
    }

    public function test_scenario_02_pdf_uploaded_to_ktp_rejected(): void
    {
        Storage::fake('local');

        $pdfFile = UploadedFile::fake()->createWithContent('ktp-dokumen.pdf', $this->validPdfBytes());

        $response = $this->from('/daftar-mitra')
            ->post('/daftar-mitra', array_merge($this->validBasePayload(), [
                'dokumen_ktp' => $pdfFile,
            ]));

        $response->assertStatus(302);
        $response->assertRedirect('/daftar-mitra');
        $response->assertSessionHasErrors([
            'dokumen_ktp' => 'Foto KTP harus berupa file gambar (JPG, PNG, WEBP).',
        ]);

        $this->assertDatabaseCount('mitra_applications', 0);
        $this->assertEmpty(Storage::disk('local')->allFiles('dokumen-mitra'));
    }

    public function test_scenario_03_oversized_ktp_image_over_2mb_rejected(): void
    {
        Storage::fake('local');

        // Valid PNG header + payload > 2048 KB (~2100 KB)
        $oversizedPngBytes = $this->tinyValidPngBytes() . str_repeat("\0", 2100 * 1024);
        $oversizedImage = UploadedFile::fake()->createWithContent('ktp-besar.png', $oversizedPngBytes);

        $response = $this->from('/daftar-mitra')
            ->post('/daftar-mitra', array_merge($this->validBasePayload(), [
                'dokumen_ktp' => $oversizedImage,
            ]));

        $response->assertStatus(302);
        $response->assertRedirect('/daftar-mitra');
        $response->assertSessionHasErrors([
            'dokumen_ktp' => 'Ukuran file maksimal 2 MB (2048 KB).',
        ]);

        $this->assertDatabaseCount('mitra_applications', 0);
        $this->assertEmpty(Storage::disk('local')->allFiles('dokumen-mitra'));
    }

    public function test_scenario_04_valid_ktp_image_and_optional_pdf_stored_successfully(): void
    {
        Storage::fake('local');

        $validKtpImage = UploadedFile::fake()->createWithContent('ktp-valid.png', $this->tinyValidPngBytes());
        $validSupportingPdf = UploadedFile::fake()->createWithContent('sim-pendukung.pdf', $this->validPdfBytes());

        $response = $this->from('/daftar-mitra')
            ->post('/daftar-mitra', array_merge($this->validBasePayload(), [
                'dokumen_ktp'       => $validKtpImage,
                'dokumen_pendukung' => $validSupportingPdf,
            ]));

        $response->assertStatus(302);
        $response->assertRedirect(route('mitra.register.form'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('mitra_applications', 1);

        $application = MitraApplication::firstOrFail();
        $this->assertEquals('Budi Santoso', $application->nama_lengkap);
        $this->assertNotEmpty($application->dokumen_ktp);
        $this->assertNotEmpty($application->dokumen_pendukung);
        $this->assertStringStartsWith('dokumen-mitra/', $application->dokumen_ktp);
        $this->assertStringStartsWith('dokumen-mitra/', $application->dokumen_pendukung);

        Storage::disk('local')->assertExists($application->dokumen_ktp);
        Storage::disk('local')->assertExists($application->dokumen_pendukung);
    }

    public function test_dokumen_pendukung_rejects_invalid_mime_and_oversized_file(): void
    {
        Storage::fake('local');

        $validKtp = UploadedFile::fake()->createWithContent('ktp-valid.png', $this->tinyValidPngBytes());
        $invalidTxt = UploadedFile::fake()->createWithContent('dokumen.txt', 'Teks biasa bukan gambar atau PDF.');

        $mimeResponse = $this->from('/daftar-mitra')
            ->post('/daftar-mitra', array_merge($this->validBasePayload(), [
                'dokumen_ktp'       => $validKtp,
                'dokumen_pendukung' => $invalidTxt,
            ]));

        $mimeResponse->assertStatus(302);
        $mimeResponse->assertSessionHasErrors([
            'dokumen_pendukung' => 'Dokumen pendukung harus berupa gambar atau PDF.',
        ]);
        $this->assertDatabaseCount('mitra_applications', 0);

        $validKtp2 = UploadedFile::fake()->createWithContent('ktp-valid-2.png', $this->tinyValidPngBytes());
        $oversizedPdf = UploadedFile::fake()->createWithContent(
            'pendukung-besar.pdf',
            $this->validPdfBytes() . str_repeat('A', 2100 * 1024)
        );

        $sizeResponse = $this->from('/daftar-mitra')
            ->post('/daftar-mitra', array_merge($this->validBasePayload(), [
                'dokumen_ktp'       => $validKtp2,
                'dokumen_pendukung' => $oversizedPdf,
            ]));

        $sizeResponse->assertStatus(302);
        $sizeResponse->assertSessionHasErrors([
            'dokumen_pendukung' => 'Ukuran file maksimal 2 MB (2048 KB).',
        ]);
        $this->assertDatabaseCount('mitra_applications', 0);
    }
}
