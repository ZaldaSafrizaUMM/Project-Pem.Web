<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * // WEEK 9 - TASK 03: Feature Tests untuk Integrasi Database & CRUD Layanan SHIFT
 */
class Week9Task03CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_services_dynamically_from_database(): void
    {
        $this->seed(ServiceSeeder::class);

        $customService = Service::create([
            'nama'           => 'Layanan Eksklusif Database Uji',
            'deskripsi'      => 'Deskripsi layanan khusus yang hanya ada di database untuk memastikan tidak ada hard-code.',
            'kategori'       => 'cleaning',
            'kategori_label' => 'Sanitasi Uji',
            'harga'          => 175000,
            'ikon'           => 'cleaning_services',
            'badge'          => 'Baru DB',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee($customService->nama);
        $response->assertSee('Rp 175.000');

        // Filter kategori cleaning harus menampilkan layanan cleaning dan menyembunyikan moving
        $cleaningResponse = $this->get('/?category=cleaning');
        $cleaningResponse->assertStatus(200);
        $cleaningResponse->assertSee($customService->nama);
        $cleaningResponse->assertDontSee('Jasa Pindahan Kos & Rumah (Moving & Armada)');
    }

    public function test_read_services_management_page_displays_database_records(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->get(route('services.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Layanan');
        $response->assertSee('Jasa Pindahan Kos & Rumah (Moving & Armada)');
        $response->assertSee('Jasa Deep Cleaning & Sanitasi Ruangan');
    }

    public function test_create_service_stores_to_database_and_appears_on_home_and_index(): void
    {
        $createForm = $this->get(route('services.create'));
        $createForm->assertStatus(200);
        $createForm->assertSee('Tambah Layanan SHIFT Baru');

        $payload = [
            'nama'           => 'Layanan Pindahan Kantor Malam',
            'deskripsi'      => 'Layanan relokasi perlengkapan kantor di luar jam kerja dengan pengawalan penuh.',
            'kategori'       => 'moving',
            'kategori_label' => 'Logistik Korporat',
            'harga'          => 450000,
            'ikon'           => 'airport_shuttle',
            'badge'          => 'Kilat 24 Jam',
            'fitur'          => "Tim Malam Khusus\nAsuransi Penuh",
        ];

        $storeResponse = $this->post(route('services.store'), $payload);
        $storeResponse->assertRedirect(route('services.index'));
        $storeResponse->assertSessionHas('success');

        $this->assertDatabaseHas('services', [
            'nama'     => 'Layanan Pindahan Kantor Malam',
            'kategori' => 'moving',
            'harga'    => 450000,
        ]);

        // Pastikan tampil kembali pada READ index dan Beranda '/'
        $this->get(route('services.index'))->assertSee('Layanan Pindahan Kantor Malam');
        $this->get('/')->assertSee('Layanan Pindahan Kantor Malam')->assertSee('Rp 450.000');
    }

    public function test_update_service_modifies_database_record(): void
    {
        $service = Service::create([
            'nama'           => 'Layanan Awal',
            'deskripsi'      => 'Deskripsi awal sebelum diperbarui melalui form edit.',
            'kategori'       => 'moving',
            'kategori_label' => 'Pindahan',
            'harga'          => 60000,
            'ikon'           => 'local_shipping',
            'badge'          => 'Awal',
        ]);

        $editForm = $this->get(route('services.edit', $service));
        $editForm->assertStatus(200);
        $editForm->assertSee('Layanan Awal');

        $updateResponse = $this->put(route('services.update', $service), [
            'nama'           => 'Layanan Diperbarui SHIFT',
            'deskripsi'      => 'Deskripsi baru setelah berhasil diupdate ke database SQLite.',
            'kategori'       => 'cleaning',
            'kategori_label' => 'Sanitasi Premium',
            'harga'          => 195000,
            'ikon'           => 'cleaning_services',
            'badge'          => 'Terupdate',
            'fitur'          => "Sterilisasi Lengkap\nGaransi Bersih",
        ]);

        $updateResponse->assertRedirect(route('services.index'));
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('services', [
            'id'       => $service->id,
            'nama'     => 'Layanan Diperbarui SHIFT',
            'kategori' => 'cleaning',
            'harga'    => 195000,
        ]);

        $this->get('/')->assertSee('Layanan Diperbarui SHIFT')->assertSee('Rp 195.000');
    }

    public function test_delete_service_removes_record_from_database(): void
    {
        $service = Service::create([
            'nama'           => 'Layanan Sementara Untuk Dihapus',
            'deskripsi'      => 'Layanan uji coba untuk memastikan alur DELETE berjalan tanpa error.',
            'kategori'       => 'moving',
            'kategori_label' => 'Uji Hapus',
            'harga'          => 55000,
        ]);

        $deleteResponse = $this->delete(route('services.destroy', $service));
        $deleteResponse->assertRedirect(route('services.index'));
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);

        $this->get('/')->assertDontSee('Layanan Sementara Untuk Dihapus');
    }

    public function test_validation_rejects_invalid_service_input(): void
    {
        $response = $this->post(route('services.store'), [
            'nama'      => '',
            'deskripsi' => 'pendek',
            'kategori'  => 'invalid',
            'harga'     => -500,
        ]);

        $response->assertSessionHasErrors(['nama', 'deskripsi', 'kategori', 'harga']);
    }

    public function test_existing_task02_json_endpoints_remain_working(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->get('/services')->assertStatus(200)->assertJsonCount(6);
        $this->get('/services/1')->assertStatus(200);
        $this->get('/program')->assertStatus(200)->assertJsonCount(6);
    }
}
