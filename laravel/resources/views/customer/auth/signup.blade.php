<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Customer Account</title>
    @if (config('services.recaptcha.site_key') && config('services.recaptcha.secret'))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
</head>
<body>
    <main>
        <h1>Create an account</h1>
        @if ($errors->any())
            <div role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('customer.signup.submit') }}">
            @csrf
            <label for="first_name">First name</label>
            <input id="first_name" name="first_name" value="{{ old('first_name') }}" required autocomplete="given-name">
            <label for="last_name">Last name</label>
            <input id="last_name" name="last_name" value="{{ old('last_name') }}" required autocomplete="family-name">
            <label for="phone_country_code">Phone country</label>
            <select id="phone_country_code" name="phone_country_code" required>
                <option value="">Select a country</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) old('phone_country_code') === (string) $country->id)>
                        {{ $country->nicename }} (+{{ $country->phonecode }})
                    </option>
                @endforeach
            </select>
            <label for="phone">Phone number</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel">
            <label for="user_email">Email address</label>
            <input id="user_email" name="user_email" type="email" value="{{ old('user_email') }}" required autocomplete="email">
            <label for="password">Password (at least 8 characters)</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            @if (config('services.recaptcha.site_key') && config('services.recaptcha.secret'))
                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            @endif
            <button type="submit">Create account</button>
        </form>
        <p><a href="{{ route('customer.login') }}">Already have an account? Sign in</a></p>
    </main>
</body>
</html>
