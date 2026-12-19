<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * // WEEK 10 - TASK 02: Feature Test untuk Request & Validation Layanan SHIFT
 * Menguji 3 skenario validasi utama:
 * 1. Input Kosong (ditolak + pesan error wajib diisi)
 * 2. Input Nama > 100 karakter (ditolak + pesan error batas karakter)
 * 3. Input Valid (berhasil divalidasi dan tersimpan di database)
 */
class Week10Task02ValidationTest extends TestCase
{
    use RefreshDatabase;

    private function authenticatedAdminSession(): array
    {
        return [
            'shift_admin_logged_in' => true,
            'shift_admin_email'     => 'admin@shift.id',
        ];
    }

    /**
     * Skenario 1: Input Kosong pada proses Create & Update harus ditolak
     * dan mengembalikan pesan error validasi bahasa Indonesia.
     */
    public function test_scenario_01_empty_input_rejected_with_custom_messages(): void
    {
        // 1. Create dengan payload kosong
        $response = $this->withSession($this->authenticatedAdminSession())
            ->from('/admin/services')
            ->post('/admin/services', [
                'nama'      => '',
                'deskripsi' => '',
                'harga'     => '',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/services');
        $response->assertSessionHasErrors([
            'nama'      => 'Nama layanan wajib diisi.',
            'deskripsi' => 'Deskripsi layanan wajib diisi.',
        ]);

        $this->assertDatabaseMissing('services', [
            'nama' => '',
        ]);

        // 2. Update dengan payload kosong
        $service = Service::create([
            'nama'      => 'Layanan Awal Sebelum Update',
            'deskripsi' => 'Deskripsi awal yang valid.',
            'kategori'  => 'moving',
            'harga'     => 50000,
        ]);

        $updateResponse = $this->withSession($this->authenticatedAdminSession())
            ->from('/admin/services/' . $service->id . '/edit')
            ->put('/admin/services/' . $service->id, [
                'nama'      => '',
                'deskripsi' => '',
            ]);

        $updateResponse->assertStatus(302);
        $updateResponse->assertSessionHasErrors([
            'nama'      => 'Nama layanan wajib diisi.',
            'deskripsi' => 'Deskripsi layanan wajib diisi.',
        ]);

        // Pastikan data di database tidak berubah menjadi kosong
        $service->refresh();
        $this->assertEquals('Layanan Awal Sebelum Update', $service->nama);
    }

    /**
     * Skenario 2: Input Nama melebihi batas 100 karakter harus ditolak
     * dan mengembalikan pesan error "Nama layanan maksimal 100 karakter."
     */
    public function test_scenario_02_name_exceeding_100_chars_rejected(): void
    {
        $tooLongName = str_repeat('Layanan SHIFT Super Panjang ', 5); // > 100 karakter (140 chars)
        $this->assertGreaterThan(100, mb_strlen($tooLongName));

        // 1. Create dengan nama > 100 karakter
        $response = $this->withSession($this->authenticatedAdminSession())
            ->from('/admin/services')
            ->post('/admin/services', [
                'nama'      => $tooLongName,
                'deskripsi' => 'Deskripsi valid untuk layanan dengan nama terlalu panjang.',
                'kategori'  => 'moving',
                'harga'     => 100000,
            ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'nama' => 'Nama layanan maksimal 100 karakter.',
        ]);
        $response->assertSessionDoesntHaveErrors(['deskripsi']);

        $this->assertDatabaseMissing('services', [
            'nama' => $tooLongName,
        ]);

        // 2. Update dengan nama > 100 karakter
        $service = Service::create([
            'nama'      => 'Layanan Valid Awal',
            'deskripsi' => 'Deskripsi valid awal.',
            'kategori'  => 'cleaning',
            'harga'     => 75000,
        ]);

        $updateResponse = $this->withSession($this->authenticatedAdminSession())
            ->from('/admin/services/' . $service->id . '/edit')
            ->put('/admin/services/' . $service->id, [
                'nama'      => $tooLongName,
                'deskripsi' => 'Deskripsi pembaruan yang valid.',
            ]);

        $updateResponse->assertStatus(302);
        $updateResponse->assertSessionHasErrors([
            'nama' => 'Nama layanan maksimal 100 karakter.',
        ]);

        $service->refresh();
        $this->assertEquals('Layanan Valid Awal', $service->nama);
    }

    /**
     * Skenario 3: Input Valid berhasil divalidasi, tersimpan ke database,
     * dan flash message sukses ditampilkan.
     */
    public function test_scenario_03_valid_input_stored_successfully(): void
    {
        $validPayload = [
            'nama'      => 'Jasa Pindahan Apartemen Studio Cepat',
            'deskripsi' => 'Paket pindahan studio dengan armada pick-up dan 2 helper profesional terlatih.',
            'kategori'  => 'moving',
            'harga'     => 120000,
            'ikon'      => 'local_shipping',
            'badge'     => 'Populer Mahasiswa',
        ];

        // 1. Create valid
        $response = $this->withSession($this->authenticatedAdminSession())
            ->post('/admin/services', $validPayload);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.services.index'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('services', [
            'nama'     => 'Jasa Pindahan Apartemen Studio Cepat',
            'kategori' => 'moving',
            'harga'    => 120000,
        ]);

        $createdService = Service::where('nama', 'Jasa Pindahan Apartemen Studio Cepat')->firstOrFail();

        // 2. Update valid
        $updatedPayload = [
            'nama'      => 'Jasa Deep Cleaning Studio Eksklusif',
            'deskripsi' => 'Sanitasi menyeluruh unit studio menggunakan uap panas UV-C steril.',
            'kategori'  => 'cleaning',
            'harga'     => 150000,
            'ikon'      => 'cleaning_services',
            'badge'     => 'Steril UV-C',
        ];

        $updateResponse = $this->withSession($this->authenticatedAdminSession())
            ->put('/admin/services/' . $createdService->id, $updatedPayload);

        $updateResponse->assertStatus(302);
        $updateResponse->assertRedirect(route('admin.services.index'));
        $updateResponse->assertSessionHasNoErrors();
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('services', [
            'id'       => $createdService->id,
            'nama'     => 'Jasa Deep Cleaning Studio Eksklusif',
            'kategori' => 'cleaning',
            'harga'    => 150000,
        ]);
    }

    /**
     * Skenario Tambahan: Validasi Harga Negatif dan Kategori Tidak Valid
     */
    public function test_additional_validation_negative_price_and_invalid_category(): void
    {
        $response = $this->withSession($this->authenticatedAdminSession())
            ->from('/admin/services')
            ->post('/admin/services', [
                'nama'      => 'Layanan Uji Negatif',
                'deskripsi' => 'Deskripsi layanan valid.',
                'harga'     => -25000,
                'kategori'  => 'kategori_tidak_dikenal',
            ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'harga'    => 'Tarif layanan tidak boleh bernilai negatif (minimal 0).',
            'kategori' => 'Kategori layanan harus berupa moving atau cleaning.',
        ]);
    }
}
