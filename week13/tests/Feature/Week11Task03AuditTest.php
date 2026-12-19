<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * // WEEK 11 - TASK 03: Audit Keseluruhan Alur JWT Authentication & Web SHIFT
 * Memastikan seluruh skenario Postman/Insomnia & halaman web berjalan tanpa error 500.
 */
class Week11Task03AuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_valid_returns_200_and_access_token(): void
    {
        $response = $this->postJson('/api/login', [
            'email'    => 'pelanggan@shift.id',
            'password' => 'pelanggan123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
                'user' => ['id', 'name', 'email'],
            ]);
    }

    public function test_login_wrong_password_returns_401(): void
    {
        $response = $this->postJson('/api/login', [
            'email'    => 'pelanggan@shift.id',
            'password' => 'salah123',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Email atau password salah.',
            ]);
    }

    public function test_services_without_token_and_with_invalid_token_return_401(): void
    {
        // GET /api/services terbuka untuk publik (WEEK 13 - TASK 02), sedangkan mutasi tetap 401
        $this->getJson('/api/services')->assertStatus(200);

        $this->postJson('/api/services', [
            'nama'      => 'Tanpa Token',
            'deskripsi' => 'Harus 401.',
        ])->assertStatus(401);

        $this->withHeader('Authorization', 'Bearer invalidtoken123')
            ->postJson('/api/services', [
                'nama'      => 'Token Invalid',
                'deskripsi' => 'Harus 401.',
            ])
            ->assertStatus(401);
    }

    public function test_full_protected_crud_flow_with_login_token_and_logout(): void
    {
        // 1. Login untuk mendapatkan access_token
        $login = $this->postJson('/api/login', [
            'email'    => 'admin@shift.id',
            'password' => 'shiftadmin123',
        ]);
        $login->assertStatus(200);
        $token = (string) $login->json('access_token');
        $this->assertNotEmpty($token);

        $authHeaders = ['Authorization' => 'Bearer ' . $token];

        // 2. GET /api/services
        $this->withHeaders($authHeaders)
            ->getJson('/api/services')
            ->assertStatus(200)
            ->assertJsonCount(6, 'data');

        // 3. POST /api/services
        $created = $this->withHeaders($authHeaders)
            ->postJson('/api/services', [
                'nama'      => 'Jasa Pindahan Audit JWT',
                'deskripsi' => 'Pengujian end-to-end CREATE dengan JWT Bearer token.',
                'kategori'  => 'moving',
                'harga'     => 140000,
            ]);
        $created->assertStatus(201)
            ->assertJson(['message' => 'Layanan berhasil ditambahkan.']);
        $newId = $created->json('data.id');

        // 4. PUT /api/services/{id}
        $this->withHeaders($authHeaders)
            ->putJson('/api/services/' . $newId, [
                'nama'      => 'Jasa Pindahan Audit JWT (Updated)',
                'deskripsi' => 'Pengujian end-to-end UPDATE dengan JWT Bearer token.',
                'kategori'  => 'cleaning',
                'harga'     => 160000,
            ])
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Layanan berhasil diperbarui.',
                'data'    => ['id' => $newId, 'nama' => 'Jasa Pindahan Audit JWT (Updated)'],
            ]);

        // 5. DELETE /api/services/{id}
        $this->withHeaders($authHeaders)
            ->deleteJson('/api/services/' . $newId)
            ->assertStatus(200)
            ->assertJson(['message' => 'Layanan berhasil dihapus.']);

        $this->assertDatabaseMissing('services', ['id' => $newId]);

        // 6. GET /api/me & POST /api/logout
        $this->withHeaders($authHeaders)
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('user.email', 'admin@shift.id');

        $this->withHeaders($authHeaders)
            ->postJson('/api/logout')
            ->assertStatus(200);
    }

    public function test_web_shift_pages_remain_unaffected_by_api_jwt_middleware(): void
    {
        // Halaman beranda publik
        $this->get('/')->assertStatus(200)->assertSee('SHIFT');

        // Halaman admin terproteksi session web (redirect ke /admin/login, bukan error 401 JWT)
        $this->get('/admin/services')->assertRedirect('/admin/login');

        // Login admin via web session tetap normal
        $this->withSession([
            'shift_admin_logged_in' => true,
            'shift_admin_email'     => 'admin@shift.id',
        ])->get('/admin/services')->assertStatus(200);
    }
}
