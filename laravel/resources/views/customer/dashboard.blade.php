<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Customer Dashboard</title></head>
<body>
    <main>
        <h1>Welcome, {{ auth()->user()->first_name }}</h1>
        <p>Your customer account is signed in.</p>
        <form method="POST" action="{{ route('customer.logout') }}">@csrf<button type="submit">Sign out</button></form>
    </main>
</body>
</html>
