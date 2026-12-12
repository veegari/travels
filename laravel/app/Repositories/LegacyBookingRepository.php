<?php

namespace App\Repositories;

use App\Models\CarBooking;
use App\Models\FlightBooking;
use App\Models\HotelBooking;
use App\Models\LegacyBooking;
use App\Models\TourBooking;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class LegacyBookingRepository
{
    /**
     * Explicit allowlist: request input is never used as a table name.
     *
     * @var array<string, class-string<LegacyBooking>>
     */
    private const MODULES = [
        'flights' => FlightBooking::class,
        'hotels' => HotelBooking::class,
        'tours' => TourBooking::class,
        'cars' => CarBooking::class,
    ];

    /**
     * Return a customer's bookings across all supported legacy modules.
     * The user ID is always supplied by the authenticated account layer.
     *
     * @return Collection<int, LegacyBooking>
     */
    public function forCustomer(string|int $userId): Collection
    {
        return collect(self::MODULES)
            ->flatMap(fn (string $model): Collection => $model::query()
                ->forCustomer($userId)
                ->get())
            ->sortByDesc(fn (LegacyBooking $booking) => [
                $booking->booking_date,
                $booking->getKey(),
            ])
            ->values();
    }

    /**
     * Find a booking only inside a known module and only for its owner.
     *
     * @throws ModelNotFoundException
     */
    public function findForCustomer(string $module, string $reference, string|int $userId): LegacyBooking
    {
        $model = self::MODULES[$module] ?? null;

        if ($model === null) {
            throw (new ModelNotFoundException())->setModel(LegacyBooking::class);
        }

        return $model::query()
            ->forCustomer($userId)
            ->withReference($reference)
            ->firstOrFail();
    }

    /**
     * Expose the supported module keys for validation and UI generation.
     *
     * @return list<string>
     */
    public function modules(): array
    {
        return array_keys(self::MODULES);
    }
}
