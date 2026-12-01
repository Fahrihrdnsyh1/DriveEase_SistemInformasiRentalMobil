<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RbacProgress2Test extends TestCase
{
    use DatabaseTransactions;

    public function test_seeded_counts_and_default_rbac_matrix_are_correct(): void
    {
        $this->assertGreaterThanOrEqual(3, Role::count());
        $this->assertSame(11, Permission::count());
        $this->assertGreaterThanOrEqual(3, User::count());

        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();

        $this->assertCount(11, $admin->getPermissionSlugs());
        $this->assertTrue($admin->hasPermission('rbac.manage'));
        $this->assertFalse($staff->hasPermission('rbac.manage'));
        $this->assertTrue($customer->hasPermission('cars.read'));
        $this->assertFalse($customer->hasPermission('rentals.manage_all'));
    }

    public function test_super_admin_can_access_rbac_and_lockout_protection_works(): void
    {
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();
        $superAdminRole = Role::where('name', 'Super Admin')->firstOrFail();

        $this->actingAs($admin)->get('/rbac')->assertOk()->assertSee('Manajemen Role');
        $this->actingAs($admin)->get("/rbac/roles/{$superAdminRole->id}/permissions")->assertOk();

        // Proteksi hapus Super Admin
        $this->actingAs($admin)
            ->delete("/rbac/roles/{$superAdminRole->id}")
            ->assertRedirect('/rbac')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', ['id' => $superAdminRole->id]);

        // Proteksi cabut rbac.manage dari Super Admin
        $this->actingAs($admin)
            ->put("/rbac/roles/{$superAdminRole->id}/permissions", ['permissions' => []])
            ->assertRedirect("/rbac/roles/{$superAdminRole->id}/permissions");

        $admin->clearPermissionCache();
        $this->assertTrue($admin->fresh()->hasPermission('rbac.manage'));
    }

    public function test_staff_and_customer_receive_custom_403_on_forbidden_routes(): void
    {
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();
        $staffRole = Role::where('name', 'Staff Rental')->firstOrFail();
        $carsDeleteId = Permission::where('slug', 'cars.delete')->value('id');
        $staffRole->permissions()->detach($carsDeleteId);
        $staff->clearPermissionCache();

        $car = Car::firstOrFail();

        $this->actingAs($staff->fresh())->get('/dashboard')->assertOk();
        $this->actingAs($staff->fresh())->get('/cars')->assertOk();
        $this->actingAs($staff->fresh())->get('/rbac')->assertStatus(403)->assertSee('rbac.manage');
        $this->actingAs($staff->fresh())->delete("/cars/{$car->id}")->assertStatus(403)->assertSee('cars.delete');

        $this->actingAs($customer)->get('/catalog')->assertOk();
        $this->actingAs($customer)->get('/my-rentals')->assertOk();
        $this->actingAs($customer)->get('/dashboard')->assertRedirect('/catalog');
        $this->actingAs($customer)->get('/rentals')->assertStatus(403)->assertSee('rentals.manage_all');
        $this->actingAs($customer)->get('/rbac')->assertStatus(403)->assertSee('rbac.manage');
    }

    public function test_dynamic_permission_sync_immediately_grants_access(): void
    {
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $staffRole = Role::where('name', 'Staff Rental')->firstOrFail();
        $carsDeleteId = Permission::where('slug', 'cars.delete')->value('id');

        $currentIds = $staffRole->permissions()->pluck('permissions.id')->all();
        $currentIds[] = $carsDeleteId;

        $this->actingAs($admin)
            ->put("/rbac/roles/{$staffRole->id}/permissions", ['permissions' => $currentIds])
            ->assertRedirect("/rbac/roles/{$staffRole->id}/permissions");

        $staff->clearPermissionCache();
        $category = \App\Models\CarCategory::firstOrFail();
        $car = Car::create([
            'category_id' => $category->id,
            'brand' => 'Toyota',
            'model' => 'Uji Hapus RBAC',
            'plate_number' => 'B 1111 DEL',
            'year' => 2024,
            'transmission' => 'Manual',
            'seats' => 5,
            'price_per_day' => 300000.00,
            'status' => 'available',
        ]);
        $this->actingAs($staff->fresh())
            ->delete("/cars/{$car->id}")
            ->assertRedirect('/cars');
    }

    public function test_customer_registration_assigns_customer_role_and_redirects_to_catalog(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rina Penyewa',
            'email' => 'rina@example.test',
            'phone' => '081234567890',
            'address' => 'Jakarta',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/catalog');
        $user = User::where('email', 'rina@example.test')->firstOrFail();
        $this->assertSame('Customer', $user->role->name);
    }
}
