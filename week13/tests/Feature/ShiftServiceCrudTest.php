<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test Task 02: Eloquent Model Operations (Service::all(), Service::find(1), Service::create())
     */
    public function test_task02_eloquent_model_operations(): void
    {
        $this->seed(ServiceSeeder::class);

        $all = Service::all();
        $this->assertCount(6, $all);

        $first = Service::find($all->first()->id);
        $this->assertNotNull($first);
        $this->assertEquals('Jasa Pindahan Kos & Rumah (Moving & Armada)', $first->nama);

        $created = Service::create([
            'nama'      => 'Layanan Uji Eloquent Task 02',
            'deskripsi' => 'Deskripsi uji coba mass assignment Eloquent.',
            'kategori'  => 'moving',
            'harga'     => 75000,
        ]);
        $this->assertDatabaseHas('services', [
            'id'   => $created->id,
            'nama' => 'Layanan Uji Eloquent Task 02',
        ]);
    }

    /**
     * Test Task 03: Separation of Customer Homepage (/), Invite-Only Admin Login (/admin/login),
     * and Admin Command Center CRUD (/admin/services).
     */
    public function test_task03_separated_customer_and_admin_crud(): void
    {
        $this->seed(ServiceSeeder::class);

        // 1. Customer Homepage (/) is clean & shows DB services
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Panel Admin');
        $home->assertSee('Jasa Pindahan Kos & Rumah (Moving & Armada)');

        // 2. Unauthenticated access to /admin/services redirects to /admin/login
        $unauth = $this->get('/admin/services');
        $unauth->assertRedirect('/admin/login');

        // 3. Login as Admin (Invite-Only credentials)
        $login = $this->post('/admin/login', [
            'email'    => 'admin@shift.id',
            'password' => 'shiftadmin123',
        ]);
        $login->assertRedirect('/admin/services');

        // 4. CREATE at /admin/services
        $create = $this->withSession(['shift_admin_logged_in' => true, 'shift_admin_email' => 'admin@shift.id'])
            ->post('/admin/services', [
                'nama'      => 'Jasa Pindahan Kost VIP Mahasiswa',
                'deskripsi' => 'Paket pindahan kost mahasiswa lengkap dengan kardus dan helper.',
                'kategori'  => 'moving',
                'harga'     => 60000,
                'ikon'      => 'local_shipping',
                'badge'     => 'Promo Mahasiswa',
            ]);
        $create->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['nama' => 'Jasa Pindahan Kost VIP Mahasiswa']);

        // Customer Homepage immediately shows the new service
        $this->get('/')->assertSee('Jasa Pindahan Kost VIP Mahasiswa');

        $newService = Service::where('nama', 'Jasa Pindahan Kost VIP Mahasiswa')->firstOrFail();

        // 5. UPDATE at /admin/services/{id}
        $update = $this->withSession(['shift_admin_logged_in' => true, 'shift_admin_email' => 'admin@shift.id'])
            ->put('/admin/services/' . $newService->id, [
                'nama'      => 'Jasa Pindahan Kost VIP Mahasiswa (Updated)',
                'deskripsi' => 'Deskripsi terbaru setelah proses update.',
                'kategori'  => 'cleaning',
                'harga'     => 90000,
                'ikon'      => 'cleaning_services',
                'badge'     => 'Updated Badge',
            ]);
        $update->assertRedirect('/admin/services');
        $this->get('/')->assertSee('Jasa Pindahan Kost VIP Mahasiswa (Updated)');

        // 6. DELETE at /admin/services/{id}
        $delete = $this->withSession(['shift_admin_logged_in' => true, 'shift_admin_email' => 'admin@shift.id'])
            ->delete('/admin/services/' . $newService->id);
        $delete->assertRedirect('/admin/services');
        $this->assertDatabaseMissing('services', ['id' => $newService->id]);
    }
}
