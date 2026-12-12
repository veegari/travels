<?php

namespace App\Policies;

use App\Models\LegacyBooking;
use App\Models\LegacyUser;

class LegacyBookingPolicy
{
    public function viewAny(LegacyUser $user): bool
    {
        return $user->user_type === 'Customer' && $user->status === '1';
    }

    public function view(LegacyUser $user, LegacyBooking $booking): bool
    {
        return $this->viewAny($user)
            && (string) $booking->user_id === (string) $user->user_id;
    }
}
