@extends('layouts.customer')
@section('title', 'Booking details')
@section('content')
<div class="container pt-main">
    <div class="row g-4">
        <div class="col-lg-3">@include('customer.partials.sidebar')</div>
        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div><div class="pt-eyebrow mb-2">Reservation</div><h1 class="pt-title mb-1">Booking {{ $booking->booking_ref_no }}</h1><p class="pt-muted mb-0">{{ ucfirst($module) }} booking details</p></div>
                <a class="btn btn-outline-dark" href="{{ route('customer.bookings.invoice', [$module, $booking->booking_ref_no]) }}">View invoice</a>
            </div>
            <section class="pt-card pt-content mb-4">
                <div class="row g-3">
                    <div class="col-sm-6"><div class="pt-muted small">Booking status</div><div class="fw-bold">{{ ucfirst($booking->booking_status ?? 'Pending') }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Payment status</div><div class="fw-bold">{{ ucfirst($booking->payment_status ?? 'Unknown') }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Booking date</div><div class="fw-semibold">{{ $booking->booking_date ? \Illuminate\Support\Carbon::parse($booking->booking_date)->format('d M Y') : '—' }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Reference</div><div class="fw-semibold">{{ $booking->booking_ref_no }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Service</div><div class="fw-semibold">{{ ucfirst($module) }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Supplier</div><div class="fw-semibold">{{ $booking->supplier ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Travel / stay start</div><div class="fw-semibold">{{ $booking->checkin ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Travel / stay end</div><div class="fw-semibold">{{ $booking->checkout ?: '—' }}</div></div>
                    @if ($booking->pnr)
                        <div class="col-sm-6"><div class="pt-muted small">Booking / confirmation number</div><div class="fw-semibold">{{ $booking->pnr }}</div></div>
                    @endif
                    @if ($module === 'hotels' && $booking->hotel_name)
                        <div class="col-12"><div class="pt-muted small">Hotel</div><div class="fw-semibold">{{ $booking->hotel_name }}</div></div>
                    @elseif ($module === 'tours' && $booking->tours_name)
                        <div class="col-12"><div class="pt-muted small">Tour</div><div class="fw-semibold">{{ $booking->tours_name }}</div></div>
                    @elseif ($module === 'cars' && $booking->cars_name)
                        <div class="col-12"><div class="pt-muted small">Vehicle</div><div class="fw-semibold">{{ $booking->cars_name }}</div></div>
                    @endif
                    <div class="col-sm-6"><div class="pt-muted small">Adults</div><div class="fw-semibold">{{ $booking->adults ?? '—' }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Children</div><div class="fw-semibold">{{ $booking->childs ?? '—' }}</div></div>
                </div>
            </section>
            <section class="pt-card pt-content">
                <div class="d-flex justify-content-between align-items-center"><h2 class="h5 fw-bold mb-0">Booking amount</h2><div class="h5 fw-bold mb-0">{{ $booking->currency_markup ?? $booking->currency_original ?? '' }} {{ $booking->price_markup ?? '—' }}</div></div>
                <p class="pt-muted small mt-2 mb-0">This page displays the reservation information recorded in your account. Supplier and payment updates may take additional time to appear.</p>
            </section>
            <a class="btn btn-link px-0 mt-3" href="{{ route('customer.bookings') }}">← Back to my bookings</a>
        </div>
    </div>
</div>
@endsection
