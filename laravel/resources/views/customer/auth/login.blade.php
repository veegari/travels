<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Login</title>
</head>
<body>
    <main>
        <h1>Sign in</h1>
        @if ($errors->any())
            <div role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('customer.login.submit') }}">
            @csrf
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            <label><input type="checkbox" name="remember" value="1"> Remember me</label>
            <button type="submit">Sign in</button>
        </form>
        <p><a href="{{ route('password.request') }}">Forgot your password?</a></p>
        <p><a href="{{ route('customer.signup') }}">Create an account</a></p>
    </main>
</body>
</html>
