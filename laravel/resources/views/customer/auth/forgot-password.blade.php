<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Reset password</title></head>
<body>
    <main>
        <h1>Reset your password</h1>
        <p>Enter the email address associated with your customer account. If it is eligible, we will email a secure reset link.</p>
        @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<div role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            <button type="submit">Send reset link</button>
        </form>
        <p><a href="{{ route('login') }}">Return to sign in</a></p>
    </main>
</body>
</html>
