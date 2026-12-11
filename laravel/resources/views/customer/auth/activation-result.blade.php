<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Account activation</title></head>
<body>
    <main>
        <h1>{{ $activated ? 'Account activated' : 'Activation link unavailable' }}</h1>
        <p>{{ $message }}</p>
        @if ($activated)
            <a href="{{ route('customer.login') }}">Sign in</a>
        @else
            <a href="{{ route('customer.signup') }}">Create an account</a>
        @endif
    </main>
</body>
</html>
