<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * // WEEK 13 - TASK 02: Feature Test Konsumsi Service API via Fetch API & Split Proteksi Endpoint
 */
class Week13Task02FetchApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_read_endpoints_work_without_jwt_token(): void
    {
        $this->seed(ServiceSeeder::class);
        $first = Service::firstOrFail();

        // 1. GET /api/services publik tanpa token -> 200 OK
        $listResponse = $this->getJson('/api/services');
        $listResponse->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'nama', 'deskripsi', 'kategori', 'harga'],
                ],
            ])
            ->assertJsonCount(6, 'data');

        // 2. GET /api/services/{id} publik tanpa token -> 200 OK
        $detailResponse = $this->getJson('/api/services/' . $first->id);
        $detailResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id'   => $first->id,
                    'nama' => $first->nama,
                ],
            ]);

        // 3. GET /api/services?category=cleaning memfilter kategori
        $cleaningResponse = $this->getJson('/api/services?category=cleaning');
        $cleaningResponse->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_write_endpoints_remain_protected_by_jwt_middleware(): void
    {
        $this->seed(ServiceSeeder::class);
        $service = Service::firstOrFail();

        // Tanpa token -> POST, PUT, DELETE harus ditolak 401
        $this->postJson('/api/services', [
            'nama'      => 'Tanpa Token',
            'deskripsi' => 'Harus ditolak 401.',
        ])->assertStatus(401);

        $this->putJson('/api/services/' . $service->id, [
            'nama'      => 'Update Tanpa Token',
            'deskripsi' => 'Harus ditolak 401.',
        ])->assertStatus(401);

        $this->deleteJson('/api/services/' . $service->id)
            ->assertStatus(401);

        // Dengan token invalid -> POST harus ditolak 401
        $this->withHeader('Authorization', 'Bearer invalidtoken123')
            ->postJson('/api/services', [
                'nama'      => 'Token Invalid',
                'deskripsi' => 'Harus ditolak 401.',
            ])->assertStatus(401);

        // Dengan token valid -> POST, PUT, DELETE berhasil
        $user = User::create([
            'name'     => 'Admin API Test',
            'email'    => 'admin.api@shift.id',
            'role'     => 'admin',
            'phone'    => '081111111111',
            'password' => Hash::make('secret123'),
        ]);
        $token = (string) auth('api')->fromUser($user);
        $headers = ['Authorization' => 'Bearer ' . $token];

        $createRes = $this->withHeaders($headers)->postJson('/api/services', [
            'nama'      => 'Layanan Baru Fetch Sync',
            'deskripsi' => 'Ditambahkan melalui API terautentikasi dan langsung terbaca di GET /api/services.',
            'kategori'  => 'moving',
            'harga'     => 145000,
        ]);
        $createRes->assertStatus(201);
        $newId = $createRes->json('data.id');

        // Langsung terbaca pada endpoint publik GET /api/services
        $this->getJson('/api/services')
            ->assertStatus(200)
            ->assertJsonFragment(['nama' => 'Layanan Baru Fetch Sync']);

        $this->withHeaders($headers)->putJson('/api/services/' . $newId, [
            'nama'      => 'Layanan Updated Fetch Sync',
            'deskripsi' => 'Diperbarui via JWT API.',
            'kategori'  => 'cleaning',
            'harga'     => 180000,
        ])->assertStatus(200);

        $this->withHeaders($headers)->deleteJson('/api/services/' . $newId)
            ->assertStatus(200);
    }

    public function test_home_page_contains_fetch_api_catalog_integration_and_clean_ui(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');
        $response->assertStatus(200);

        // Pastikan elemen DOM dinamis, loading, error, dan pemanggilan fetch('/api/services') ada
        $response->assertSee('id="servicesCatalogGrid"', false);
        $response->assertSee('id="servicesLoadingState"', false);
        $response->assertSee('id="servicesErrorState"', false);
        $response->assertSee('/api/services', false);
        $response->assertSee('response.json()', false);
        $response->assertSee("'Accept': 'application/json'", false);

        // Pastikan tidak ada teks teknis kuliah tampil di browser
        $response->assertDontSee('Week 13');
        $response->assertDontSee('Task 02');
        $response->assertDontSee('Fetch API');
    }
}
