<?php

namespace App\Providers;

use App\Auth\LegacyEloquentUserProvider;
use App\Models\CarBooking;
use App\Models\FlightBooking;
use App\Models\HotelBooking;
use App\Models\TourBooking;
use App\Policies\LegacyBookingPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Auth::provider('legacy-eloquent', function ($app, array $config) {
            return new LegacyEloquentUserProvider($app['hash'], $config['model']);
        });

        Gate::policy(FlightBooking::class, LegacyBookingPolicy::class);
        Gate::policy(HotelBooking::class, LegacyBookingPolicy::class);
        Gate::policy(TourBooking::class, LegacyBookingPolicy::class);
        Gate::policy(CarBooking::class, LegacyBookingPolicy::class);
    }
}
