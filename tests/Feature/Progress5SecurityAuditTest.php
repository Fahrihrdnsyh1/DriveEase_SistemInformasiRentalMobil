<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Progress5SecurityAuditTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login_on_all_protected_routes(): void
    {
        $protectedUrls = [
            '/dashboard',
            '/rbac',
            '/categories',
            '/cars',
            '/cars/create',
            '/users',
            '/catalog',
            '/my-rentals',
            '/rentals',
        ];

        foreach ($protectedUrls as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_public_login_and_register_pages_do_not_expose_demo_credentials(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Armada Terawat')
            ->assertDontSee('admin@rentalmobil.test')
            ->assertDontSee('AKUN DEMO PENGUJIAN');

        $this->get('/register')
            ->assertOk()
            ->assertDontSee('Role: Customer')
            ->assertDontSee('admin@rentalmobil.test');
    }

    public function test_permission_count_badges_only_appear_for_super_admin(): void
    {
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('izin)');
        $this->actingAs($staff)->get('/dashboard')->assertOk()->assertDontSee('izin)');
        $this->actingAs($customer)->get('/catalog')->assertOk()->assertDontSee('izin)');
    }

    public function test_direct_url_bypass_attempts_are_blocked_with_403(): void
    {
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();
        $car = Car::firstOrFail();
        $rental = Rental::firstOrFail();

        // Customer tidak boleh menembak route admin/staff langsung via URL
        $this->actingAs($customer)->get('/rbac')->assertStatus(403);
        $this->actingAs($customer)->get('/categories')->assertStatus(403);
        $this->actingAs($customer)->get('/cars/create')->assertStatus(403);
        $this->actingAs($customer)->get("/cars/{$car->id}/edit")->assertStatus(403);
        $this->actingAs($customer)->delete("/cars/{$car->id}")->assertStatus(403);
        $this->actingAs($customer)->get('/users')->assertStatus(403);
        $this->actingAs($customer)->get('/rentals')->assertStatus(403);
        $this->actingAs($customer)->get("/rentals/{$rental->id}")->assertStatus(403);
        $this->actingAs($customer)->patch("/rentals/{$rental->id}/confirm")->assertStatus(403);
        $this->actingAs($customer)->delete("/rentals/{$rental->id}")->assertStatus(403);

        // Staff tidak boleh mengakses route khusus Super Admin
        $this->actingAs($staff)->get('/rbac')->assertStatus(403);
        $this->actingAs($staff)->get('/users')->assertStatus(403);
        $this->actingAs($staff)->delete("/rentals/{$rental->id}")->assertStatus(403);
    }

    public function test_customer_cannot_tamper_with_another_customers_rental_idor(): void
    {
        $customerRole = Role::where('name', 'Customer')->firstOrFail();
        $otherCustomer = User::create([
            'role_id' => $customerRole->id,
            'name' => 'Penyewa Lain',
            'email' => 'other.customer@example.test',
            'password' => Hash::make('password'),
        ]);

        $pendingRental = Rental::where('status', 'pending')->firstOrFail();

        $this->actingAs($otherCustomer)
            ->patch(route('my-rentals.cancel', $pendingRental))
            ->assertStatus(403);

        $fakeProof = UploadedFile::fake()->create('spoof.png', 50, 'image/png');
        $this->actingAs($otherCustomer)
            ->post(route('my-rentals.upload-proof', $pendingRental), [
                'payment_proof' => $fakeProof,
            ])
            ->assertStatus(403);
    }

    public function test_custom_404_page_renders_cleanly(): void
    {
        $this->get('/halaman-yang-tidak-ada-404')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan');
    }
}
