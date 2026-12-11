<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Profile</title></head>
<body>
    <main>
        <nav>
            <a href="{{ route('customer.dashboard') }}">Dashboard</a>
            <a href="{{ route('customer.bookings') }}">Bookings</a>
            <a href="{{ route('customer.wallet') }}">Wallet</a>
        </nav>
        <h1>My Profile</h1>
        @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<div role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('customer.profile.update') }}">
            @csrf
            @method('PUT')
            <label for="first_name">First name</label>
            <input id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
            <label for="last_name">Last name</label>
            <input id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
            <label for="email">Email address</label>
            <input id="email" type="email" value="{{ $user->email }}" disabled>
            <label for="phone_country_code">Phone country</label>
            <select id="phone_country_code" name="phone_country_code" required>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) old('phone_country_code', $user->phone_country_code) === (string) $country->id)>
                        {{ $country->nicename }} (+{{ $country->phonecode }})
                    </option>
                @endforeach
            </select>
            <label for="phone">Phone number</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" required>
            <label for="country_code">Country of residence</label>
            <select id="country_code" name="country_code">
                <option value="">Select a country</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) old('country_code', $user->country_code) === (string) $country->id)>{{ $country->nicename }}</option>
                @endforeach
            </select>
            <label for="state">State / Region</label>
            <input id="state" name="state" value="{{ old('state', $user->state) }}">
            <label for="city">City</label>
            <input id="city" name="city" value="{{ old('city', $user->city) }}">
            <label for="address1">Address line 1</label>
            <input id="address1" name="address1" value="{{ old('address1', $user->address1) }}">
            <label for="address2">Address line 2</label>
            <input id="address2" name="address2" value="{{ old('address2', $user->address2) }}">
            <hr>
            <h2>Change password (optional)</h2>
            <label for="current_password">Current password</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password">
            <label for="new_password">New password</label>
            <input id="new_password" name="new_password" type="password" minlength="8" autocomplete="new-password">
            <label for="new_password_confirmation">Confirm new password</label>
            <input id="new_password_confirmation" name="new_password_confirmation" type="password" minlength="8" autocomplete="new-password">
            <button type="submit">Save profile</button>
        </form>
    </main>
</body>
</html>
