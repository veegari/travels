<?php

namespace Tests\\Feature;

use App\\Models\\LegacyUser;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Http\\UploadedFile;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;
use Illuminate\\Support\\Facades\\Storage;
use Tests\\TestCase;

class InventoryCreationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        Schema::create('users', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('user_id');
            $table->string('user_type');
            $table->string('status');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
        });
        DB::table('users')->insert([
            'id' => 7, 'user_id' => 'legacy-admin-7', 'user_type' => 'Admin',
            'status' => '1', 'first_name' => 'Staff', 'last_name' => 'Member',
            'email' => 'staff@example.test',
        ]);
        Schema::create('users_roles', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('type_name');
            $table->text('permissions')->nullable();
        });
        DB::table('users_roles')->insert([
            'type_name' => 'Admin',
            'permissions' => json_encode([
                'hotels' => ['add' => ''],
                'tours' => ['add' => ''],
                'cars' => ['add' => ''],
            ]),
        ]);
        Schema::create('currencies', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('name');
            $table->string('status');
        });
        DB::table('currencies')->insert(['name' => 'USD', 'status' => '1']);
        Schema::create('tours_types', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('name');
        });
        DB::table('tours_types')->insert(['id' => 2, 'name' => 'Private']);
        Schema::create('hotels', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('status');
            $table->string('img')->nullable();
            $table->integer('hotel_type_id');
            $table->text('desc')->nullable();
            $table->string('stars')->nullable();
            $table->string('featured');
            $table->string('user_id');
            $table->string('location')->nullable();
            $table->text('amenities')->nullable();
            $table->text('policy')->nullable();
            $table->string('hotel_email')->nullable();
            $table->string('hotel_phone')->nullable();
            $table->string('hotel_website')->nullable();
            $table->string('refundable');
            $table->string('currency');
            $table->string('address')->nullable();
            $table->string('checkin')->nullable();
            $table->string('checkout')->nullable();
            $table->text('cancellation');
            $table->integer('booking_age_requirement');
        });
        Schema::create('tours', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('name');
            $table->integer('tour_owned_by');
            $table->integer('tour_type')->nullable();
            $table->text('location')->nullable();
            $table->integer('tour_max_adults');
            $table->integer('tour_max_child');
            $table->integer('tour_max_infant');
            $table->decimal('tour_adult_price', 12, 2);
            $table->decimal('tour_child_price', 12, 2);
            $table->decimal('tour_infant_price', 12, 2);
            $table->integer('tour_days')->nullable();
            $table->integer('tour_nights')->nullable();
            $table->integer('tour_hours')->nullable();
            $table->string('tour_status');
            $table->string('img')->nullable();
            $table->string('module');
            $table->string('status');
            $table->string('featured');
            $table->string('user_id');
            $table->string('module_type');
            $table->string('currency');
            $table->string('refundable');
            $table->integer('rating');
            $table->text('desc')->nullable();
            $table->text('policy')->nullable();
            $table->integer('tour_created_at')->nullable();
        });
        Schema::create('cars', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('name');
            $table->integer('user_id');
            $table->integer('car_passengers')->nullable();
            $table->integer('car_doors')->nullable();
            $table->string('car_transmission')->nullable();
            $table->string('car_baggage')->nullable();
            $table->integer('price');
            $table->text('policy')->nullable();
            $table->text('desc')->nullable();
            $table->string('car_address')->nullable();
            $table->string('airport_code')->nullable();
            $table->string('car_country');
            $table->string('car_city');
            $table->string('car_status');
            $table->string('img')->nullable();
            $table->string('module');
            $table->string('status');
            $table->string('featured');
            $table->string('currency');
            $table->string('refundable');
            $table->integer('car_created_at')->nullable();
        });
    }

    public function test_staff_can_create_hotel_with_uploaded_image_and_legacy_owner_reference(): void
    {
        $this->actingAs($this->staff());
        $this->post('/admin/inventory/hotels', [
            'name' => 'New Safari Lodge', 'currency' => 'USD', 'status' => '0', 'featured' => '0',
            'location' => 'Serengeti', 'booking_age_requirement' => 18,
            'image' => UploadedFile::fake()->image('lodge.jpg'),
        ])->assertRedirect('/admin/inventory/hotels/1');

        $hotel = DB::table('hotels')->first();
        $this->assertSame('legacy-admin-7', $hotel->user_id);
        $this->assertSame('0', $hotel->status);
        $this->assertStringStartsWith('inventory/hotels/', $hotel->img);
        Storage::disk('public')->assertExists($hotel->img);
    }

    public function test_staff_can_create_tour_and_car_with_their_distinct_legacy_owner_fields(): void
    {
        $this->actingAs($this->staff());
        $this->post('/admin/inventory/tours', [
            'name' => 'Crater Day Tour', 'currency' => 'USD', 'status' => '0', 'featured' => '0',
            'location' => 'Ngorongoro', 'tour_type' => 2,
            'tour_max_adults' => 6, 'tour_max_child' => 2, 'tour_max_infant' => 1,
            'tour_adult_price' => 300, 'tour_child_price' => 150, 'tour_infant_price' => 0,
            'tour_status' => 'Yes',
        ])->assertRedirect('/admin/inventory/tours/1');

        $this->post('/admin/inventory/cars', [
            'name' => 'Toyota Land Cruiser', 'currency' => 'USD', 'status' => '0', 'featured' => '0',
            'price' => 180, 'car_city' => 'Arusha', 'car_country' => 'Tanzania', 'car_status' => 'Yes',
        ])->assertRedirect('/admin/inventory/cars/1');

        $this->assertDatabaseHas('tours', [
            'id' => 1, 'tour_owned_by' => 7, 'user_id' => 'legacy-admin-7',
            'module_type' => 'tours', 'refundable' => '0', 'rating' => 0,
        ]);
        $this->assertDatabaseHas('cars', [
            'id' => 1, 'user_id' => 7, 'car_city' => 'Arusha', 'currency' => 'USD',
        ]);
    }

    private function staff(): LegacyUser
    {
        return LegacyUser::query()->findOrFail(7);
    }
}
