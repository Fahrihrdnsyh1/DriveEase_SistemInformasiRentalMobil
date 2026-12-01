<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class Progress4RentalTest extends TestCase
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

    public function test_catalog_filtering_and_availability_buttons(): void
    {
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();

        $availableCar = Car::where('status', 'available')->firstOrFail();
        $rentedCar = Car::where('status', 'rented')->firstOrFail();

        $this->actingAs($customer)
            ->get('/catalog')
            ->assertOk()
            ->assertSee($availableCar->model)
            ->assertSee(route('rentals.create', $availableCar))
            ->assertSee($rentedCar->model)
            ->assertDontSee(route('rentals.create', $rentedCar));

        // Pencarian & filter kategori
        $this->actingAs($customer)
            ->get('/catalog?search=Ertiga&category_id=' . $availableCar->category_id)
            ->assertOk()
            ->assertSee('Suzuki Ertiga GX');

        // Tidak boleh membuka form booking untuk mobil berstatus rented
        $this->actingAs($customer)
            ->get(route('rentals.create', $rentedCar))
            ->assertRedirect('/catalog')
            ->assertSessionHas('error');
    }

    public function test_end_to_end_customer_booking_to_staff_return_with_late_fee(): void
    {
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();
        $staff = User::where('email', 'staff@rentalmobil.test')->firstOrFail();
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();

        $category = \App\Models\CarCategory::firstOrFail();
        $car = Car::create([
            'category_id' => $category->id,
            'brand' => 'Suzuki',
            'model' => 'Ertiga Uji E2E',
            'plate_number' => 'B 9876 E2E',
            'year' => 2024,
            'transmission' => 'Automatic',
            'seats' => 7,
            'price_per_day' => 380000.00,
            'status' => 'available',
        ]);
        $this->assertSame('available', $car->status);

        $today = Carbon::today();
        $startDate = $today->copy()->toDateString();
        $endDate = $today->copy()->addDays(1)->toDateString(); // 2 hari sewa

        // 1. Customer membuat pesanan (backend wajib hitung ulang total_days & total_price)
        $this->actingAs($customer)
            ->post(route('rentals.store', $car), [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'notes' => 'Uji E2E Booking',
            ])
            ->assertRedirect('/my-rentals')
            ->assertSessionHas('success');

        $rental = Rental::where('car_id', $car->id)->latest('id')->firstOrFail();
        $this->assertMatchesRegularExpression('/^RNT-\d{8}-\d{4}$/', $rental->booking_code);
        $this->assertSame(2, $rental->total_days);
        $this->assertEquals(760000.00, (float) $rental->total_price);
        $this->assertSame('pending', $rental->status);

        // 2. Customer mengunggah bukti bayar dari halaman /my-rentals
        $proof1 = UploadedFile::fake()->create('bukti_bayar_1.png', 100, 'image/png');
        $this->actingAs($customer)
            ->post(route('my-rentals.upload-proof', $rental), [
                'payment_proof' => $proof1,
            ])
            ->assertRedirect('/my-rentals')
            ->assertSessionHas('success');

        $rental->refresh();
        $this->assertNotNull($rental->payment_proof);
        $proof1Full = public_path($rental->payment_proof);
        $this->createdFiles[] = $proof1Full;
        $this->assertFileExists($proof1Full);

        // 3. Staff membuka halaman /rentals dan detail transaksi
        $this->actingAs($staff)->get('/rentals?search=' . $rental->booking_code)
            ->assertOk()
            ->assertSee($rental->booking_code);
        $this->actingAs($staff)->get(route('rentals.show', $rental))
            ->assertOk()
            ->assertSee($rental->booking_code)
            ->assertSee('Verifikasi &amp; Konfirmasi Pesanan', false);

        // 4. Staff melakukan Verifikasi / Confirm (pending -> confirmed, car -> rented)
        $this->actingAs($staff)
            ->patch(route('rentals.confirm', $rental))
            ->assertRedirect(route('rentals.show', $rental))
            ->assertSessionHas('success');

        $rental->refresh();
        $car->refresh();
        $this->assertSame('confirmed', $rental->status);
        $this->assertSame($staff->id, $rental->verified_by);
        $this->assertSame('rented', $car->status);

        // 5. Staff melakukan Serah Terima Unit (confirmed -> ongoing)
        $this->actingAs($staff)
            ->patch(route('rentals.handover', $rental))
            ->assertRedirect(route('rentals.show', $rental))
            ->assertSessionHas('success');

        $rental->refresh();
        $this->assertSame('ongoing', $rental->status);

        // 6. Staff memproses Pengembalian terlambat 2 hari (actual_return_date = end_date + 2)
        $actualReturnDate = $today->copy()->addDays(3)->toDateString();
        $this->actingAs($staff)
            ->patch(route('rentals.return', $rental), [
                'actual_return_date' => $actualReturnDate,
            ])
            ->assertRedirect(route('rentals.show', $rental))
            ->assertSessionHas('success');

        $rental->refresh();
        $car->refresh();
        $this->assertSame('returned', $rental->status);
        $this->assertSame($actualReturnDate, $rental->actual_return_date->toDateString());
        $this->assertEquals(760000.00, (float) $rental->late_fee); // 2 hari * Rp 380.000
        $this->assertSame('available', $car->status);

        // 7. Staff tidak punya izin rentals.delete → 403 Forbidden
        $this->actingAs($staff)
            ->delete(route('rentals.destroy', $rental))
            ->assertStatus(403)
            ->assertSee('rentals.delete');

        // 8. Super Admin punya rentals.delete → hapus transaksi beserta file bukti bayar
        $this->actingAs($admin)
            ->delete(route('rentals.destroy', $rental))
            ->assertRedirect('/rentals')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('rentals', ['id' => $rental->id]);
        $this->assertFileDoesNotExist($proof1Full);
    }

    public function test_customer_can_cancel_own_pending_rental_and_dashboard_shows_revenue(): void
    {
        $customer = User::where('email', 'customer@rentalmobil.test')->firstOrFail();
        $admin = User::where('email', 'admin@rentalmobil.test')->firstOrFail();

        $pendingRental = Rental::where('status', 'pending')->firstOrFail();

        // Customer membatalkan pesanan pending miliknya sendiri
        $this->actingAs($customer)
            ->patch(route('my-rentals.cancel', $pendingRental))
            ->assertRedirect('/my-rentals')
            ->assertSessionHas('success');

        $pendingRental->refresh();
        $this->assertSame('cancelled', $pendingRental->status);

        // Dashboard Admin menampilkan pendapatan dari transaksi returned (termasuk denda = Rp 1.400.000)
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Rp 1.400.000')
            ->assertSee('5 Transaksi Penyewaan Terbaru');
    }
}
