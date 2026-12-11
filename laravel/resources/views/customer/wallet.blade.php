<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Wallet</title></head>
<body>
    <main>
        <nav>
            <a href="{{ route('customer.dashboard') }}">Dashboard</a>
            <a href="{{ route('customer.profile') }}">Profile</a>
            <a href="{{ route('customer.bookings') }}">Bookings</a>
        </nav>
        <h1>My Wallet</h1>
        <p>Balance: {{ $user->currency_id }} {{ $user->balance ?? '0' }}</p>
        <p>Wallet payments and transactions will be connected in the payments phase.</p>
    </main>
</body>
</html>
