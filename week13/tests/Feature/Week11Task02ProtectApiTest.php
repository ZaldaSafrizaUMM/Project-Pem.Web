<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * // WEEK 11 - TASK 02: Feature Test untuk Proteksi RESTful API Layanan SHIFT (/api/services)
 * Memvalidasi perlindungan endpoint CRUD /api/services menggunakan JWT auth:api middleware.
 */
class Week11Task02ProtectApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $validToken;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan user aktif untuk pengujian autentikasi JWT
        $this->user = User::create([
            'name'     => 'Dimas Pratama',
            'email'    => 'pelanggan@shift.id',
            'phone'    => '0812-3456-7890',
            'role'     => 'pelanggan',
            'password' => Hash::make('pelanggan123'),
        ]);

        // Terbitkan token JWT yang valid tanpa menyetel user in-memory pada guard
        // agar request tanpa token / token palsu tetap diuji secara realistis.
        $this->validToken = (string) auth('api')->fromUser($this->user);
    }

    /**
     * Skenario 1 (Tanpa Token): Endpoint mutasi CRUD /api/services (POST/PUT/DELETE) menolak request tanpa token dengan status 401.
     */
    public function test_all_service_endpoints_reject_requests_without_token(): void
    {
        $this->seed(ServiceSeeder::class);
        $service = Service::firstOrFail();

        // 1. GET /api/services & GET /api/services/{id} kini publik untuk katalog frontend (WEEK 13 - TASK 02)
        $this->getJson('/api/services')->assertStatus(200);
        $this->getJson('/api/services/' . $service->id)->assertStatus(200);

        // 2. POST /api/services tanpa token -> 401
        $this->postJson('/api/services', [
            'nama'      => 'Jasa Pindahan Unauthenticated',
            'deskripsi' => 'Deskripsi tanpa token',
        ])->assertStatus(401)
          ->assertJson([
              'message' => 'Unauthenticated. Token JWT tidak ditemukan atau tidak valid.',
          ]);

        // 3. PUT /api/services/{id} tanpa token -> 401
        $this->putJson('/api/services/' . $service->id, [
            'nama'      => 'Update Tanpa Token',
            'deskripsi' => 'Deskripsi update',
        ])->assertStatus(401);

        // 4. DELETE /api/services/{id} tanpa token -> 401
        $this->deleteJson('/api/services/' . $service->id)
            ->assertStatus(401);
    }

    /**
     * Skenario 2 (Token Invalid): Request mutasi dengan header Bearer token palsu/invalid ditolak dengan status 401.
     */
    public function test_request_with_invalid_token_is_rejected_with_401(): void
    {
        $this->seed(ServiceSeeder::class);

        $invalidHeaders = [
            'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.invalidtoken.signature',
        ];

        $this->withHeaders($invalidHeaders)
            ->postJson('/api/services', [
                'nama'      => 'Token Palsu',
                'deskripsi' => 'Harus ditolak 401.',
            ])
            ->assertStatus(401);
    }

    /**
     * Skenario 3 (Token Valid): GET /api/services berhasil diakses dengan status 200 OK saat menyertakan token valid.
     */
    public function test_get_services_returns_200_when_bearer_token_is_valid(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->validToken)
            ->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'nama', 'deskripsi', 'kategori', 'harga'],
                ],
            ]);
    }

    /**
     * Skenario 4 (Token Valid): POST /api/services berhasil menyimpan layanan baru dengan status 201 Created.
     */
    public function test_post_service_succeeds_when_bearer_token_is_valid(): void
    {
        $payload = [
            'nama'      => 'Jasa Deep Cleaning Sofa Premium',
            'deskripsi' => 'Pembersihan mendalam material fabric sofa menggunakan chemical anti bakteri.',
            'kategori'  => 'cleaning',
            'harga'     => 150000,
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->validToken)
            ->postJson('/api/services', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Layanan berhasil ditambahkan.',
                'data'    => [
                    'nama' => 'Jasa Deep Cleaning Sofa Premium',
                ],
            ]);

        $this->assertDatabaseHas('services', [
            'nama' => 'Jasa Deep Cleaning Sofa Premium',
        ]);
    }

    /**
     * Skenario 5 (Token Valid): PUT /api/services/{id} berhasil memperbarui layanan dengan status 200 OK.
     */
    public function test_put_service_succeeds_when_bearer_token_is_valid(): void
    {
        $service = Service::create([
            'nama'      => 'Layanan Lama',
            'deskripsi' => 'Deskripsi layanan sebelum update',
            'kategori'  => 'moving',
            'harga'     => 90000,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->validToken)
            ->putJson('/api/services/' . $service->id, [
                'nama'      => 'Layanan Baru Diperbarui via JWT API',
                'deskripsi' => 'Deskripsi layanan setelah update',
                'kategori'  => 'cleaning',
                'harga'     => 120000,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Layanan berhasil diperbarui.',
                'data'    => [
                    'id'   => $service->id,
                    'nama' => 'Layanan Baru Diperbarui via JWT API',
                ],
            ]);
    }

    /**
     * Skenario 6 (Token Valid): DELETE /api/services/{id} berhasil menghapus layanan dengan status 200 OK.
     */
    public function test_delete_service_succeeds_when_bearer_token_is_valid(): void
    {
        $service = Service::create([
            'nama'      => 'Layanan Siap Dihapus',
            'deskripsi' => 'Akan dihapus via API',
            'kategori'  => 'moving',
            'harga'     => 50000,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->validToken)
            ->deleteJson('/api/services/' . $service->id);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Layanan berhasil dihapus.',
            ]);

        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }
}
