<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * // WEEK 10 - TASK 03: Feature Test untuk RESTful API Layanan SHIFT (/api/services)
 */
class Week10Task03ApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Skenario 1: GET /api/services mengembalikan seluruh layanan dengan format {"data": [...]} dan status 200.
     */
    public function test_get_all_services_returns_200_with_data_wrapper(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'nama', 'deskripsi', 'kategori', 'harga', 'created_at', 'updated_at'],
                ],
            ])
            ->assertJsonCount(6, 'data');
    }

    /**
     * Skenario 2: POST /api/services dengan input valid menyimpan data baru -> status 201 + message & data.
     */
    public function test_post_valid_service_returns_201_and_persists_to_database(): void
    {
        $payload = [
            'nama'      => 'Jasa Pindahan Apartemen Express API',
            'deskripsi' => 'Layanan pindahan unit apartemen cepat via RESTful API SHIFT.',
            'kategori'  => 'moving',
            'harga'     => 175000,
        ];

        $response = $this->postJson('/api/services', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Layanan berhasil ditambahkan.',
                'data'    => [
                    'nama'      => 'Jasa Pindahan Apartemen Express API',
                    'deskripsi' => 'Layanan pindahan unit apartemen cepat via RESTful API SHIFT.',
                    'kategori'  => 'moving',
                    'harga'     => 175000,
                ],
            ]);

        $this->assertDatabaseHas('services', [
            'nama' => 'Jasa Pindahan Apartemen Express API',
        ]);
    }

    /**
     * Skenario 3: GET /api/services/{id} mengembalikan detail layanan (200) atau 404 jika tidak ditemukan.
     */
    public function test_get_service_detail_returns_200_and_404_when_missing(): void
    {
        $service = Service::create([
            'nama'      => 'Jasa Sanitasi Sofa',
            'deskripsi' => 'Pembersihan noda dan tungau sofa dengan hydro-vacuum.',
            'kategori'  => 'cleaning',
            'harga'     => 95000,
        ]);

        $this->getJson('/api/services/' . $service->id)
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id'   => $service->id,
                    'nama' => 'Jasa Sanitasi Sofa',
                ],
            ]);

        $this->getJson('/api/services/99999')
            ->assertStatus(404)
            ->assertJson([
                'message' => 'Layanan tidak ditemukan.',
            ]);
    }

    /**
     * Skenario 4: PUT/PATCH /api/services/{id} memperbarui layanan -> status 200 (atau 404 / 422).
     */
    public function test_put_and_patch_service_update_returns_200_and_handles_404_and_422(): void
    {
        $service = Service::create([
            'nama'      => 'Layanan Awal API',
            'deskripsi' => 'Deskripsi awal sebelum update via API.',
            'kategori'  => 'moving',
            'harga'     => 80000,
        ]);

        // PUT valid
        $this->putJson('/api/services/' . $service->id, [
            'nama'      => 'Layanan Updated via PUT',
            'deskripsi' => 'Deskripsi diperbarui melalui PUT endpoint.',
            'kategori'  => 'cleaning',
            'harga'     => 125000,
        ])->assertStatus(200)
          ->assertJson([
              'message' => 'Layanan berhasil diperbarui.',
              'data'    => [
                  'id'       => $service->id,
                  'nama'     => 'Layanan Updated via PUT',
                  'kategori' => 'cleaning',
                  'harga'    => 125000,
              ],
          ]);

        // PATCH valid
        $this->patchJson('/api/services/' . $service->id, [
            'nama'      => 'Layanan Updated via PATCH',
            'deskripsi' => 'Deskripsi diperbarui melalui PATCH endpoint.',
        ])->assertStatus(200)
          ->assertJson([
              'message' => 'Layanan berhasil diperbarui.',
              'data'    => [
                  'id'   => $service->id,
                  'nama' => 'Layanan Updated via PATCH',
              ],
          ]);

        // Validasi gagal -> 422 JSON
        $this->putJson('/api/services/' . $service->id, [
            'nama'      => '',
            'deskripsi' => '',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['nama', 'deskripsi']);

        // ID tidak ditemukan -> 404 JSON
        $this->putJson('/api/services/99999', [
            'nama'      => 'Valid Nama',
            'deskripsi' => 'Valid Deskripsi',
        ])->assertStatus(404)
          ->assertJson([
              'message' => 'Layanan tidak ditemukan.',
          ]);
    }

    /**
     * Skenario 5: DELETE /api/services/{id} menghapus data -> status 200 (atau 404 jika tidak ada).
     */
    public function test_delete_service_returns_200_and_404_when_missing(): void
    {
        $service = Service::create([
            'nama'      => 'Layanan Untuk Dihapus API',
            'deskripsi' => 'Akan dihapus via DELETE /api/services/{id}.',
            'kategori'  => 'moving',
            'harga'     => 65000,
        ]);

        $this->deleteJson('/api/services/' . $service->id)
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Layanan berhasil dihapus.',
            ]);

        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);

        $this->deleteJson('/api/services/' . $service->id)
            ->assertStatus(404)
            ->assertJson([
                'message' => 'Layanan tidak ditemukan.',
            ]);
    }

    /**
     * Skenario 6: POST /api/services dengan payload kosong / nama > 100 karakter mengembalikan JSON 422 (bukan redirect HTML).
     */
    public function test_post_invalid_payload_returns_json_422_without_redirect(): void
    {
        // Uji payload kosong dengan header Accept: application/json
        $emptyResponse = $this->post('/api/services', [], [
            'Accept' => 'application/json',
        ]);

        $emptyResponse->assertStatus(422)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonValidationErrors(['nama', 'deskripsi']);

        // Uji nama > 100 karakter
        $tooLongResponse = $this->postJson('/api/services', [
            'nama'      => str_repeat('A', 101),
            'deskripsi' => 'Deskripsi valid.',
        ]);

        $tooLongResponse->assertStatus(422)
            ->assertJsonValidationErrors(['nama']);
    }
}
