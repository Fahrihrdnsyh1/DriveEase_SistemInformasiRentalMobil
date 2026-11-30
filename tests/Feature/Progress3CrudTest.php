<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarCategory;
use App\Models\Permission;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Progress3CrudTest extends TestCase
{
    use DatabaseTransactions;

    /** @var array<int, string> */
    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        parent::tearDown();
    }

    public function test_categories_crud_and_delete_protection(): void
    {
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();

        // Customer ditolak 403
        $this->actingAs($customer)->get('/categories')->assertStatus(403)->assertSee('categories.manage');

        // Index menampilkan withCount('cars')
        $this->actingAs($staff)->get('/categories')->assertOk()->assertSee('MPV')->assertSee('1 unit');

        // Create kategori baru
        $this->actingAs($staff)->post('/categories', [
            'name' => 'Sedan Premium',
            'description' => 'Mobil sedan nyaman untuk perjalanan bisnis.',
        ])->assertRedirect('/categories')->assertSessionHas('success');

        $category = CarCategory::where('name', 'Sedan Premium')->firstOrFail();

        // Validasi nama unik bahasa Indonesia
        $this->actingAs($staff)->post('/categories', [
            'name' => 'Sedan Premium',
        ])->assertSessionHasErrors('name');

        // Edit kategori
        $this->actingAs($staff)->put("/categories/{$category->id}", [
            'name' => 'Sedan Eksekutif',
            'description' => 'Update deskripsi',
        ])->assertRedirect('/categories')->assertSessionHas('success');

        $this->assertDatabaseHas('car_categories', ['id' => $category->id, 'name' => 'Sedan Eksekutif']);

        // Tolak hapus kategori yang masih memiliki mobil
        $mpv = CarCategory::where('name', 'MPV')->firstOrFail();
        $this->actingAs($staff)->delete("/categories/{$mpv->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('car_categories', ['id' => $mpv->id]);

        // Hapus kategori kosong berhasil
        $this->actingAs($staff)->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('car_categories', ['id' => $category->id]);
    }

    public function test_cars_crud_image_upload_replace_delete_and_rental_protection(): void
    {
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();
        $category = CarCategory::firstOrFail();

        // Index dengan search & filter
        $this->actingAs($admin)
            ->get('/cars?search=Avanza&status=available')
            ->assertOk()
            ->assertSee('Toyota Avanza G');

        // Create dengan upload foto ke public/uploads/cars
        $file1 = UploadedFile::fake()->create('avanza.png', 120, 'image/png');
        $this->actingAs($admin)->post('/cars', [
            'category_id' => $category->id,
            'brand' => 'Suzuki',
            'model' => 'Ertiga Hybrid',
            'plate_number' => 'b 7777 eee',
            'year' => 2024,
            'transmission' => 'Automatic',
            'seats' => 7,
            'price_per_day' => 420000,
            'status' => 'available',
            'image' => $file1,
        ])->assertRedirect('/cars')->assertSessionHas('success');

        $car = Car::where('plate_number', 'B 7777 EEE')->firstOrFail();
        $this->assertNotNull($car->image_path);
        $this->assertStringStartsWith('uploads/cars/', $car->image_path);
        $firstPhotoFull = public_path($car->image_path);
        $this->createdFiles[] = $firstPhotoFull;
        $this->assertFileExists($firstPhotoFull);

        // Detail page
        $this->actingAs($admin)->get("/cars/{$car->id}")->assertOk()->assertSee('Suzuki Ertiga Hybrid');

        // Edit dengan ganti foto → foto lama harus terhapus
        $file2 = UploadedFile::fake()->create('ertiga_new.webp', 150, 'image/webp');
        $this->actingAs($admin)->put("/cars/{$car->id}", [
            'category_id' => $category->id,
            'brand' => 'Suzuki',
            'model' => 'Ertiga Cruise',
            'plate_number' => 'B 7777 EEE',
            'year' => 2024,
            'transmission' => 'Automatic',
            'seats' => 7,
            'price_per_day' => 450000,
            'status' => 'maintenance',
            'image' => $file2,
        ])->assertRedirect('/cars')->assertSessionHas('success');

        $car->refresh();
        $secondPhotoFull = public_path($car->image_path);
        $this->createdFiles[] = $secondPhotoFull;
        $this->assertFileDoesNotExist($firstPhotoFull);
        $this->assertFileExists($secondPhotoFull);

        // Proteksi hapus jika mobil memiliki relasi di tabel rentals
        $rental = Rental::create([
            'booking_code' => 'RNT-20261130-9999',
            'user_id' => $customer->id,
            'car_id' => $car->id,
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-02',
            'total_days' => 2,
            'total_price' => 900000,
            'late_fee' => 0,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->delete("/cars/{$car->id}")
            ->assertRedirect('/cars')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('cars', ['id' => $car->id]);
        $this->assertFileExists($secondPhotoFull);

        // Setelah tidak ada rental, hapus mobil + foto berhasil
        $rental->delete();
        $this->actingAs($admin)->delete("/cars/{$car->id}")
            ->assertRedirect('/cars')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('cars', ['id' => $car->id]);
        $this->assertFileDoesNotExist($secondPhotoFull);
    }

    public function test_cars_granular_rbac_buttons_and_staff_delete_toggle(): void
    {
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();
        $staffRole = Role::where('name', 'Staff Rental')->firstOrFail();
        $carsDeleteId = Permission::where('slug', 'cars.delete')->value('id');
        $car = Car::firstOrFail();

        // Pastikan kondisi awal uji Staff tidak memiliki cars.delete (otomatis rollback oleh transaksi)
        $staffRole->permissions()->detach($carsDeleteId);
        $staff->clearPermissionCache();

        // Customer punya cars.read tapi tidak punya create/update/delete
        $this->actingAs($customer)->get('/cars')
            ->assertOk()
            ->assertDontSee('Tambah Mobil')
            ->assertDontSee(route('cars.edit', $car))
            ->assertDontSee('name="_method" value="DELETE"', false);
        $this->actingAs($customer)->get('/cars/create')->assertStatus(403)->assertSee('cars.create');
        $this->actingAs($customer)->get("/cars/{$car->id}/edit")->assertStatus(403)->assertSee('cars.update');
        $this->actingAs($customer)->delete("/cars/{$car->id}")->assertStatus(403)->assertSee('cars.delete');

        // Staff default: lihat Tambah & Edit, TIDAK lihat Hapus
        $this->actingAs($staff->fresh())->get('/cars')
            ->assertOk()
            ->assertSee('Tambah Mobil')
            ->assertSee(route('cars.edit', $car))
            ->assertDontSee('name="_method" value="DELETE"', false);

        // Aktifkan cars.delete untuk Staff Rental lewat /rbac
        $ids = $staffRole->permissions()->pluck('permissions.id')->all();
        $ids[] = $carsDeleteId;

        $this->actingAs($admin)->put("/rbac/roles/{$staffRole->id}/permissions", [
            'permissions' => $ids,
        ])->assertRedirect("/rbac/roles/{$staffRole->id}/permissions");

        // Kini Staff melihat form Hapus di halaman /cars
        $staff->clearPermissionCache();
        $this->actingAs($staff->fresh())->get('/cars')
            ->assertOk()
            ->assertSee('name="_method" value="DELETE"', false);
    }

    public function test_users_crud_optional_password_and_self_delete_protection(): void
    {
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $staffRole = Role::where('name', 'Staff Rental')->firstOrFail();
        $customerRole = Role::where('name', 'Customer')->firstOrFail();

        // Staff ditolak 403
        $this->actingAs($staff)->get('/users')->assertStatus(403)->assertSee('users.manage');

        // Index + filter role
        $this->actingAs($admin)
            ->get("/users?role_id={$staffRole->id}")
            ->assertOk()
            ->assertSee('Budi Staff')
            ->assertDontSee('Andi Customer');

        // Create user baru
        $this->actingAs($admin)->post('/users', [
            'name' => 'Dewi Operator',
            'email' => 'dewi@rentalmobil.test',
            'role_id' => $staffRole->id,
            'phone' => '081234567899',
            'address' => 'Surabaya',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/users')->assertSessionHas('success');

        $newUser = User::where('email', 'dewi@rentalmobil.test')->firstOrFail();
        $originalPasswordHash = $newUser->password;

        // Edit tanpa mengubah password → password lama tetap dipertahankan
        $this->actingAs($admin)->put("/users/{$newUser->id}", [
            'name' => 'Dewi Senior',
            'email' => 'dewi@rentalmobil.test',
            'role_id' => $customerRole->id,
            'phone' => '081234567800',
            'address' => 'Malang',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect('/users')->assertSessionHas('success');

        $newUser->refresh();
        $this->assertSame('Dewi Senior', $newUser->name);
        $this->assertSame($customerRole->id, $newUser->role_id);
        $this->assertSame($originalPasswordHash, $newUser->password);

        // Edit dengan password baru → password berubah
        $this->actingAs($admin)->put("/users/{$newUser->id}", [
            'name' => 'Dewi Senior',
            'email' => 'dewi@rentalmobil.test',
            'role_id' => $customerRole->id,
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertRedirect('/users')->assertSessionHas('success');

        $newUser->refresh();
        $this->assertTrue(Hash::check('baru12345', $newUser->password));

        // Proteksi tidak bisa hapus akun sendiri yang sedang login
        $this->actingAs($admin)->delete("/users/{$admin->id}")
            ->assertRedirect('/users')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Hapus user lain berhasil
        $this->actingAs($admin)->delete("/users/{$newUser->id}")
            ->assertRedirect('/users')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }
}
