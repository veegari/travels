<?php

namespace App\\Http\\Controllers;

use App\\Models\\FlightBooking;
use App\\Repositories\\LegacyBookingRepository;
use Illuminate\\Support\\Facades\\Auth;
use Illuminate\\Support\\Facades\\Gate;
use Illuminate\\View\\View;

class CustomerBookingController extends \\Illuminate\\Routing\\Controller
{
    public function show(string $module, string $reference, LegacyBookingRepository $bookings): View
    {
        $booking = $bookings->findForCustomer($module, $reference, (string) Auth::user()->user_id);
        Gate::authorize('view', $booking);

        return view('customer.bookings.show', [
            'booking' => $booking,
            'module' => $module,
        ]);
    }

    public function invoice(string $module, string $reference, LegacyBookingRepository $bookings): View
    {
        $booking = $bookings->findForCustomer($module, $reference, (string) Auth::user()->user_id);
        Gate::authorize('view', $booking);

        return view('customer.bookings.invoice', [
            'booking' => $booking,
            'module' => $module,
        ]);
    }
}
