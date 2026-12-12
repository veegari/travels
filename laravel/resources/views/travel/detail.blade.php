@extends('layouts.storefront')

@section('title', $item->name.' | '.ucfirst(rtrim($module, 's')))
@section('description', 'Explore details, features and booking information for '.$item->name.'.')

@section('content')
<main class="results-page">
    <section class="results-hero">
        <div class="site-container">
            <a href="{{ url()->previous() }}" class="results-back">← Back to results</a>
            <span class="eyebrow eyebrow-dark">{{ strtoupper($module === 'cars' ? 'CAR RENTAL' : rtrim($module, 's')) }}</span>
            <h1>{{ $item->name }}</h1>
            <p>{{ $module === 'hotels' ? trim(($item->city_name ?? '').', '.($item->country_name ?? ''), ', ') : ($item->location ?? $item->car_city ?? '') }}</p>
        </div>
    </section>

    <section class="results-content site-container">
        <div class="detail-layout">
            <article class="detail-main">
                <div class="detail-cover">
                    <img src="{{ !empty($item->img) ? asset('uploads/'.$item->img) : asset('assets/img/hotel.jpg') }}" alt="{{ $item->name }}">
                </div>
                <div class="detail-copy">
                    <h2>About this {{ $module === 'cars' ? 'vehicle' : rtrim($module, 's') }}</h2>
                    @if($module === 'tours')
                        <div class="detail-description">{!! nl2br(e(strip_tags((string) ($item->desc ?? 'More information will be provided by our travel team.')))) !!}</div>
                        <div class="detail-facts">
                            @if($item->type_name)<span>{{ $item->type_name }}</span>@endif
                            @if($item->tour_days)<span>{{ $item->tour_days }} days</span>@endif
                            @if($item->tour_max_adults)<span>Up to {{ $item->tour_max_adults }} adults</span>@endif
                        </div>
                        @if($item->inclusions->isNotEmpty())
                            <h3>Included</h3><ul>@foreach($item->inclusions as $entry)<li>{{ $entry }}</li>@endforeach</ul>
                        @endif
                        @if($item->exclusions->isNotEmpty())
                            <h3>Not included</h3><ul>@foreach($item->exclusions as $entry)<li>{{ $entry }}</li>@endforeach</ul>
                        @endif
                        @if($item->itinerary->isNotEmpty())
                            <h3>Itinerary</h3><ol>@foreach($item->itinerary as $entry)<li>{{ $entry }}</li>@endforeach</ol>
                        @endif
                    @elseif($module === 'cars')
                        <div class="detail-description">{!! nl2br(e(strip_tags((string) ($item->desc ?? 'Vehicle details are available on request.')))) !!}</div>
                        <div class="detail-facts">
                            <span>{{ $item->car_passengers ?: 'Capacity varies' }} passengers</span>
                            <span>{{ $item->car_transmission ?: 'Transmission not specified' }}</span>
                            <span>{{ $item->car_baggage ?: 'Luggage not specified' }} luggage</span>
                            @if($item->car_city)<span>{{ $item->car_city }}</span>@endif
                        </div>
                    @else
                        <div class="detail-description">{!! nl2br(e(strip_tags((string) ($item->desc ?? 'Contact our team for more information about this property.')))) !!}</div>
                        <div class="detail-facts">
                            @if($item->stars)<span>{{ $item->stars }} star rating</span>@endif
                            @if($item->address)<span>{{ $item->address }}</span>@endif
                            @if($item->hotel_phone)<span>{{ $item->hotel_phone }}</span>@endif
                        </div>
                        @if($item->managed_rooms->isNotEmpty())
                            <h3>Managed room categories</h3>
                            <ul>@foreach($item->managed_rooms as $room)<li>{{ $room->room_name }} · {{ $room->room_quantity }} room(s) listed in inventory</li>@endforeach</ul>
                        @endif
                        <div class="results-notice"><strong>Availability and booking</strong><p>This property uses managed room inventory. Dates and rates must be rechecked and reserved through the dedicated inventory transaction. This page does not confirm a room or accept payment.</p></div>
                    @endif
                </div>
            </article>

            <aside class="detail-sidebar">
                @if($module === 'tours')
                    <h2>Get your tour quote</h2>
                    <p>Choose your date and party. The final price is calculated on the server using the current catalogue rate and markup.</p>
                    @auth
                        <form class="detail-quote-form" data-quote-url="{{ route('customer.quotes.tours') }}">
                            @csrf
                            <input type="hidden" name="tour_id" value="{{ $item->id }}">
                            <label>Tour date<input type="date" name="date" min="{{ now()->toDateString() }}" required></label>
                            <label>Adults<input type="number" name="adults" min="1" max="30" value="2" required></label>
                            <label>Children<input type="number" name="childs" min="0" max="30" value="0"></label>
                            <label>Currency<select name="currency" required>@foreach(DB::table('currencies')->where('status','1')->orderByDesc('default')->orderBy('name')->get(['name']) as $currencyOption)<option value="{{ $currencyOption->name }}" @selected($currencyOption->name === $currency)>{{ $currencyOption->name }}</option>@endforeach</select></label>
                            <button type="submit" class="results-primary">Calculate verified quote</button>
                        </form>
                        <div class="detail-quote-result" aria-live="polite"></div>
                        <form class="detail-booking-form" method="POST" action="{{ route('customer.bookings.store', $module) }}" hidden>
                            @csrf
                            <input type="hidden" name="quote" value="">
                            <h3>Contact details</h3>
                            <div class="detail-form-grid">
                                <label>First name<input name="contact[first_name]" value="{{ auth()->user()->first_name }}" maxlength="50" required></label>
                                <label>Last name<input name="contact[last_name]" value="{{ auth()->user()->last_name }}" maxlength="50" required></label>
                                <label>Email<input type="email" name="contact[email]" value="{{ auth()->user()->email }}" maxlength="225" required></label>
                                <label>Country<input name="contact[country]" maxlength="100" required></label>
                                <label>Phone country code<select name="contact[phone_country_code]" required><option value="">Select code</option>@foreach(DB::table('countries')->orderBy('nicename')->get(['id','nicename','phonecode']) as $countryOption)<option value="{{ $countryOption->id }}">{{ $countryOption->nicename }} (+{{ $countryOption->phonecode }})</option>@endforeach</select></label>
                                <label>Phone number<input name="contact[phone]" maxlength="25" required></label>
                                <label class="detail-address">Address<input name="contact[address]" maxlength="500" required></label>
                            </div>
                            <h3>Lead traveller</h3>
                            <div class="detail-form-grid">
                                <label>Traveller first name<input name="guests[0][first_name]" required></label>
                                <label>Traveller last name<input name="guests[0][last_name]" required></label>
                            </div>
                            <button type="submit" class="results-primary">Continue to booking</button>
                        </form>
                    @else
                        <p><a class="results-primary" href="{{ route('login') }}">Sign in to get a quote</a></p>
                    @endauth
                @elseif($module === 'cars')
                    <h2>Get your car quote</h2>
                    <p>Choose pickup and return dates and passenger count. The catalogue has a fixed rate rather than a per-day rate, so the quote preserves the selected rental period without multiplying the listed price by days.</p>
                    @auth
                        <form class="detail-quote-form" data-quote-url="{{ route('customer.quotes.cars') }}">
                            @csrf
                            <input type="hidden" name="car_id" value="{{ $item->id }}">
                            <input type="hidden" name="from_airport" value="{{ $item->airport_code }}">
                            <label>Pickup date<input type="date" name="date" min="{{ now()->toDateString() }}" required></label>
                            <label>Return date<input type="date" name="return_date" min="{{ now()->addDay()->toDateString() }}" required></label>
                            <label>Adults<input type="number" name="adults" min="1" max="30" value="2" required></label>
                            <label>Children<input type="number" name="childs" min="0" max="30" value="0"></label>
                            <label>Currency<select name="currency" required>@foreach(DB::table('currencies')->where('status','1')->orderByDesc('default')->orderBy('name')->get(['name']) as $currencyOption)<option value="{{ $currencyOption->name }}" @selected($currencyOption->name === $currency)>{{ $currencyOption->name }}</option>@endforeach</select></label>
                            <button type="submit" class="results-primary">Calculate verified quote</button>
                        </form>
                        <div class="detail-quote-result" aria-live="polite"></div>
                        <form class="detail-booking-form" method="POST" action="{{ route('customer.bookings.store', $module) }}" hidden>
                            @csrf
                            <input type="hidden" name="quote" value="">
                            <h3>Contact details</h3>
                            <div class="detail-form-grid">
                                <label>First name<input name="contact[first_name]" value="{{ auth()->user()->first_name }}" maxlength="50" required></label>
                                <label>Last name<input name="contact[last_name]" value="{{ auth()->user()->last_name }}" maxlength="50" required></label>
                                <label>Email<input type="email" name="contact[email]" value="{{ auth()->user()->email }}" maxlength="225" required></label>
                                <label>Country<input name="contact[country]" maxlength="100" required></label>
                                <label>Phone country code<select name="contact[phone_country_code]" required><option value="">Select code</option>@foreach(DB::table('countries')->orderBy('nicename')->get(['id','nicename','phonecode']) as $countryOption)<option value="{{ $countryOption->id }}">{{ $countryOption->nicename }} (+{{ $countryOption->phonecode }})</option>@endforeach</select></label>
                                <label>Phone number<input name="contact[phone]" maxlength="25" required></label>
                                <label class="detail-address">Address<input name="contact[address]" maxlength="500" required></label>
                            </div>
                            <h3>Lead traveller</h3>
                            <div class="detail-form-grid">
                                <label>Traveller first name<input name="guests[0][first_name]" required></label>
                                <label>Traveller last name<input name="guests[0][last_name]" required></label>
                            </div>
                            <button type="submit" class="results-primary">Continue to booking</button>
                        </form>
                    @else
                        <p><a class="results-primary" href="{{ route('login') }}">Sign in to get a quote</a></p>
                    @endauth
                @else
                    <h2>Check room rates</h2>
                    <p>Choose your dates, room category and guest count. The final rack-rate quote and room reservation are checked on the server.</p>
                    @auth
                        @if($item->managed_rooms->isNotEmpty())
                            <form class="detail-quote-form" data-quote-url="{{ route('customer.quotes.managed-hotels') }}">
                                @csrf
                                <input type="hidden" name="hotel_id" value="{{ $item->id }}">
                                <label>Room category<select name="room_id" required>@foreach($item->managed_rooms as $room)<option value="{{ $room->id }}">{{ $room->room_name }} ({{ $room->room_quantity }} listed)</option>@endforeach</select></label>
                                <label>Check-in<input type="date" name="checkin" min="{{ now()->toDateString() }}" required></label>
                                <label>Check-out<input type="date" name="checkout" min="{{ now()->addDay()->toDateString() }}" required></label>
                                <label>Rooms<input type="number" name="rooms" min="1" max="20" value="1" required></label>
                                <label>Adults<input type="number" name="adults" min="1" max="30" value="2" required></label>
                                <label>Currency<select name="currency" required>@foreach(DB::table('currencies')->where('status','1')->orderByDesc('default')->orderBy('name')->get(['name']) as $currencyOption)<option value="{{ $currencyOption->name }}" @selected($currencyOption->name === $currency)>{{ $currencyOption->name }}</option>@endforeach</select></label>
                                <button type="submit" class="results-primary">Check rate and availability</button>
                            </form>
                            <div class="detail-quote-result" aria-live="polite"></div>
                            <form class="detail-booking-form" method="POST" action="{{ route('customer.bookings.store', 'hotels') }}" hidden>
                                @csrf
                                <input type="hidden" name="quote" value="">
                                <h3>Contact details</h3>
                                <div class="detail-form-grid">
                                    <label>First name<input name="contact[first_name]" value="{{ auth()->user()->first_name }}" maxlength="50" required></label>
                                    <label>Last name<input name="contact[last_name]" value="{{ auth()->user()->last_name }}" maxlength="50" required></label>
                                    <label>Email<input type="email" name="contact[email]" value="{{ auth()->user()->email }}" maxlength="225" required></label>
                                    <label>Country<input name="contact[country]" maxlength="100" required></label>
                                    <label>Phone country code<select name="contact[phone_country_code]" required><option value="">Select code</option>@foreach(DB::table('countries')->orderBy('nicename')->get(['id','nicename','phonecode']) as $countryOption)<option value="{{ $countryOption->id }}">{{ $countryOption->nicename }} (+{{ $countryOption->phonecode }})</option>@endforeach</select></label>
                                    <label>Phone number<input name="contact[phone]" maxlength="25" required></label>
                                    <label class="detail-address">Address<input name="contact[address]" maxlength="500" required></label>
                                </div>
                                <h3>Lead guest</h3>
                                <div class="detail-form-grid">
                                    <label>Guest first name<input name="guests[0][first_name]" required></label>
                                    <label>Guest last name<input name="guests[0][last_name]" required></label>
                                </div>
                                <button type="submit" class="results-primary">Reserve room</button>
                            </form>
                        @else
                            <div class="results-notice"><strong>Online room rates unavailable</strong><p>This property has no managed room categories configured for online reservations. Please contact our team before making travel arrangements.</p></div>
                        @endif
                    @else
                        <p><a class="results-primary" href="{{ route('login') }}">Sign in to check room rates</a></p>
                    @endauth
                @endif
            </aside>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.detail-quote-form').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const output = form.parentElement.querySelector('.detail-quote-result');
        const button = form.querySelector('button[type="submit"]');
        output.textContent = 'Calculating your quote…';
        button.disabled = true;
        try {
            const response = await fetch(form.dataset.quoteUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value
                },
                body: new FormData(form)
            });
            const data = await response.json();
            if (!response.ok) {
                const messages = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Unable to calculate this quote.');
                throw new Error(messages);
            }
            const summary = data.summary || {};
            output.textContent = 'Verified quote: ' + (summary.currency || '') + ' ' + Number(summary.price_markup || 0).toFixed(2) + (summary.pickup_date ? ' · ' + summary.pickup_date + ' to ' + summary.return_date + ' (' + summary.rental_days + ' days; catalogue rate basis)' : '') + '. This quote is time-limited; continue to booking while it is valid.';
            output.dataset.quoteToken = data.quote || '';
            const bookingForm = form.parentElement.querySelector('.detail-booking-form');
            bookingForm.querySelector('[name="quote"]').value = data.quote || '';
            bookingForm.hidden = false;
            output.dataset.quoteSummary = JSON.stringify(summary);
        } catch (error) {
            output.textContent = error.message || 'Unable to calculate this quote. Please try again.';
        } finally {
            button.disabled = false;
        }
    });
});
</script>
@endpush
