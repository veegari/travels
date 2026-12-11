<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Bookings</title></head>
<body>
    <main>
        <nav>
            <a href="{{ route('customer.dashboard') }}">Dashboard</a>
            <a href="{{ route('customer.profile') }}">Profile</a>
            <a href="{{ route('customer.wallet') }}">Wallet</a>
        </nav>
        <h1>My Bookings</h1>
        @if ($bookings->isEmpty())
            <p>You do not have any bookings yet.</p>
        @else
            <table>
                <thead><tr><th>Reference</th><th>Type</th><th>Date</th><th>Status</th><th>Payment</th><th>Amount</th></tr></thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_ref_no ?? '—' }}</td>
                            <td>{{ $booking->module_type ?? '—' }}</td>
                            <td>{{ $booking->booking_date ?? '—' }}</td>
                            <td>{{ $booking->booking_status ?? '—' }}</td>
                            <td>{{ $booking->payment_status ?? '—' }}</td>
                            <td>{{ $booking->currency_markup ?? '' }} {{ $booking->price_markup ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>
