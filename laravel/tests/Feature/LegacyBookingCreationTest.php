<?php

namespace Tests\Feature;

use App\Models\LegacyUser;
use App\Services\BookingQuoteService;
use App\Services\LegacyBookingCreationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Tests\TestCase;

class LegacyBookingCreationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('countries', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('phonecode');
        });
        DB::table('countries')->insert(['id' => 1, 'phonecode' => '255']);

        foreach (['flights_bookings', 'hotels_bookings', 'tours_bookings', 'cars_bookings'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table): void {
                $table->increments('booking_id');
                $table->string('booking_ref_no')->nullable();
                $table->string('module_type')->nullable();
                $table->string('booking_date')->nullable();
                $table->string('booking_status')->nullable();
                $table->string('payment_status')->nullable();
                $table->string('user_id')->nullable();
                $table->text('user_data')->nullable();
                $table->text('guest')->nullable();
                $table->string('price_original')->nullable();
                $table->string('price_markup')->nullable();
                $table->string('actual_price')->nullable();
                $table->string('currency_original')->nullable();
                $table->string('currency_markup')->nullable();
                $table->string('supplier')->nullable();
                $table->text('booking_data')->nullable();
                $table->text('routes')->nullable();
                $table->string('flight_type')->nullable();
                $table->string('checkin')->nullable();
                $table->string('checkout')->nullable();
                $table->string('hotel_id')->nullable();
                $table->string('hotel_name')->nullable();
                $table->string('hotel_phone')->nullable();
                $table->string('hotel_email')->nullable();
                $table->string('hotel_website')->nullable();
                $table->string('hotel_address')->nullable();
                $table->text('room_data')->nullable();
                $table->string('vat')->nullable();
                $table->text('tax')->nullable();
                $table->string('gst')->nullable();
                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->string('email')->nullable();
                $table->string('address')->nullable();
                $table->string('phone_country_code')->nullable();
                $table->string('phone')->nullable();
                $table->string('phone_e164')->nullable();
                $table->string('country')->nullable();
                $table->string('stars')->nullable();
                $table->string('hotel_img')->nullable();
                $table->string('location')->nullable();
                $table->string('location_cords')->nullable();
                $table->string('nationality')->nullable();
                $table->string('tours_id')->nullable();
                $table->string('tours_name')->nullable();
                $table->string('tour_type')->nullable();
                $table->string('tour_img')->nullable();
                $table->string('tour_location')->nullable();
                $table->string('tour_latitude')->nullable();
                $table->string('tour_longitude')->nullable();
                $table->string('tour_stars')->nullable();
                $table->string('car_id')->nullable();
                $table->string('cars_name')->nullable();
                $table->string('car_img')->nullable();
                $table->string('car_location')->nullable();
                $table->string('car_stars')->nullable();
                $table->string('redirect')->nullable();
                $table->string('booking_nights')->nullable();
                $table->string('adults')->nullable();
                $table->string('childs')->nullable();
                $table->string('infants')->nullable();
                $table->string('child_ages')->nullable();
                $table->string('agent_fee')->nullable();
                $table->text('booking_additional_notes')->nullable();
                $table->string('pnr')->nullable();
            });
        }
    }

    public function test_signed_quotes_create_pending_unpaid_bookings_in_each_legacy_module_table(): void
    {
        $customer = (new LegacyUser())->forceFill([
            'user_id' => 'customer-42',
            'user_type' => 'Customer',
            'status' => '1',
            'first_name' => 'Asha',
            'last_name' => 'Mushi',
            'email' => 'asha@example.test',
            'phone' => '700000000',
        ]);

        $records = [
            'flights' => [
                'price_original' => '400.00', 'price_markup' => '450.00',
                'currency_original' => 'USD', 'currency_markup' => 'USD',
                'supplier' => 'Duffel', 'booking_data' => ['offer_id' => 'offer-1'],
                'routes' => ['segments' => []],
            ],
            'hotels' => [
                'price_original' => '200.00', 'price_markup' => '230.00',
                'currency_original' => 'USD', 'currency_markup' => 'USD',
                'supplier' => 'supplier-x', 'hotel_id' => 5, 'hotel_name' => 'Test Hotel',
                'hotel_phone' => '123', 'hotel_email' => 'hotel@example.test',
                'hotel_website' => 'https://example.test', 'hotel_address' => 'Test address',
                'room_data' => [['room_id' => 3]], 'checkin' => '2027-01-10', 'checkout' => '2027-01-12',
                'stars' => '4', 'hotel_img' => 'hotel.jpg', 'location' => 'Arusha',
                'location_cords' => '-3.3,36.7', 'child_ages' => '',
            ],
            'tours' => [
                'tours_id' => 7, 'price_markup' => 150, 'actual_price' => 130,
                'currency_original' => 'USD', 'currency_markup' => 'USD',
                'supplier' => 'tours', 'tours_name' => 'Test Tour', 'tour_type' => 'private',
                'tour_img' => 'tour.jpg', 'tour_location' => 'Arusha',
                'tour_latitude' => '-3.3', 'tour_longitude' => '36.7', 'tour_stars' => '5',
            ],
            'cars' => [
                'car_id' => 8, 'price_markup' => 90, 'actual_price' => 80,
                'currency_original' => 'USD', 'currency_markup' => 'USD',
                'supplier' => 'cars', 'cars_name' => 'Test Car', 'car_img' => 'car.jpg',
                'car_location' => 'Arusha', 'car_stars' => '4',
            ],
        ];

        $creator = app(LegacyBookingCreationService::class);
        foreach ($records as $module => $record) {
            $quote = app(BookingQuoteService::class)->issue($module, 'customer-42', ['record' => $record]);
            $booking = $creator->create($module, $quote, $customer, [
                'first_name' => 'Asha', 'last_name' => 'Mushi', 'email' => 'asha@example.test',
                'address' => 'Arusha', 'phone_country_code' => 255, 'phone' => '700000000', 'country' => 'TZ',
            ], [['first_name' => 'Asha', 'last_name' => 'Mushi']]);

            $this->assertSame('customer-42', (string) $booking->user_id);
            $this->assertSame('pending', $booking->booking_status);
            $this->assertSame('unpaid', $booking->payment_status);
            $this->assertSame($module, $booking->module_type);
            if ($module !== 'flights') {
                $this->assertSame('+255700000000', $booking->phone_e164);
            }
            $this->assertSame(17, strlen($booking->booking_ref_no));
            $this->assertDatabaseHas($booking->getTable(), [
                'booking_ref_no' => $booking->booking_ref_no,
                'user_id' => 'customer-42',
                'payment_status' => 'unpaid',
            ]);
        }
    }

    public function test_quote_cannot_be_replayed_for_another_customer_or_module(): void
    {
        $quotes = app(BookingQuoteService::class);
        $token = $quotes->issue('flights', 'customer-1', ['record' => ['price_markup' => '10']]);

        try {
            $quotes->resolve($token, 'flights', 'customer-2');
            $this->fail('A quote bound to another customer must be rejected.');
        } catch (InvalidArgumentException) {
            $this->assertTrue(true);
        }

        $this->expectException(InvalidArgumentException::class);
        $quotes->resolve($token, 'cars', 'customer-1');
    }

    public function test_expired_quote_is_rejected(): void
    {
        Carbon::setTestNow('2026-12-12 10:00:00');
        $quotes = app(BookingQuoteService::class);
        $token = $quotes->issue('tours', 'customer-1', ['record' => ['price_markup' => 20]], 60);
        Carbon::setTestNow('2026-12-12 10:02:00');

        $this->expectException(InvalidArgumentException::class);
        $quotes->resolve($token, 'tours', 'customer-1');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
