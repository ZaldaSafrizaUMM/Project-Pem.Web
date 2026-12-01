<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Week9Task02Test extends TestCase
{
    use RefreshDatabase;
    /**
     * WEEK 9 - TASK 02: Uji route /test-eloquent dan query Eloquent
     */
    public function test_eloquent_test_route_works(): void
    {
        $response = $this->get('/test-eloquent');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'checklist' => [
                'model_service_dibuat'    => true,
                'model_extends_model'     => true,
                'service_create_berhasil' => true,
                'service_all_berhasil'    => true,
                'service_find_berhasil'   => true,
                'data_masuk_database'     => true,
            ],
        ]);
    }

    /**
     * WEEK 9 - TASK 02: Uji langsung query Eloquent Service::create, Service::all, Service::find
     */
    public function test_service_model_eloquent_methods(): void
    {
        // 1. Service::create
        $newService = Service::create([
            'nama'           => 'Layanan Uji Tambahan',
            'deskripsi'      => 'Deskripsi uji coba Eloquent ORM',
            'kategori'       => 'moving',
            'kategori_label' => 'Logistik Uji',
            'harga'          => 99000,
        ]);

        $this->assertNotNull($newService->id);
        $this->assertEquals('Layanan Uji Tambahan', $newService->nama);

        // 2. Service::all
        $all = Service::all();
        $this->assertGreaterThanOrEqual(1, $all->count());

        // 3. Service::find
        $found = Service::find($newService->id);
        $this->assertNotNull($found);
        $this->assertEquals('Layanan Uji Tambahan', $found->nama);
    }

    /**
     * Pastikan halaman utama tetap berjalan lancar dan tidak rusak
     */
    public function test_home_page_remains_intact(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}
