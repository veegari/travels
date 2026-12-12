@extends('layouts.customer')
@section('title', 'Booking details')
@section('content')
<div class="container pt-main">
    <div class="row g-4">
        <div class="col-lg-3">@include('customer.partials.sidebar')</div>
        <div class="col-lg-9">
            @php
                $supplierStatus = $bookingData['supplier_booking_status'] ?? 'not_recorded';
                $paymentStatus = strtolower((string) ($booking->payment_status ?? 'unknown'));
                $bookingStatus = strtolower((string) ($booking->booking_status ?? 'pending'));
                $supplierLabel = ucfirst(str_replace('_', ' ', $supplierStatus));
                $supplierMessage = match ($supplierStatus) {
                    'not_required' => 'This reservation uses locally managed inventory. No external supplier confirmation is required.',
                    'processing' => 'Your payment has been received. We are submitting your reservation to the supplier.',
                    'pending' => 'Your payment has been received. The supplier has not yet returned its final confirmation.',
                    'failed' => 'Your payment has been received, but the supplier could not confirm the reservation. Our team will review it.',
                    'unknown' => 'Your payment has been received. We are checking the supplier response before taking further action.',
                    'confirmed' => 'Your reservation has been confirmed by the supplier.',
                    'awaiting_payment' => 'Supplier booking will begin after payment is verified.',
                    default => 'Supplier confirmation details will appear here when available.',
                };
                $supplierTone = in_array($supplierStatus, ['failed', 'unknown'], true) ? 'danger' : (in_array($supplierStatus, ['pending', 'processing', 'awaiting_payment'], true) ? 'warning' : 'success');
            @endphp
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div><div class="pt-eyebrow mb-2">Reservation</div><h1 class="pt-title mb-1">Booking {{ $booking->booking_ref_no }}</h1><p class="pt-muted mb-0">{{ ucfirst($module) }} booking details</p></div>
                <a class="btn btn-outline-dark" href="{{ route('customer.bookings.invoice', [$module, $booking->booking_ref_no]) }}">View invoice</a>
            </div>

            <section class="pt-card pt-content mb-4">
                <h2 class="h5 fw-bold mb-3">Booking progress</h2>
                <div class="row g-3">
                    <div class="col-sm-4"><div class="pt-muted small mb-1">Booking status</div><span class="badge-soft">{{ ucfirst($bookingStatus) }}</span></div>
                    <div class="col-sm-4"><div class="pt-muted small mb-1">Payment status</div><span class="badge-soft">{{ ucfirst($paymentStatus) }}</span></div>
                    <div class="col-sm-4"><div class="pt-muted small mb-1">Supplier status</div><span class="badge-soft">{{ $supplierLabel }}</span></div>
                    <div class="col-12"><div class="alert alert-{{ $supplierTone }} mb-0">{{ $supplierMessage }}</div></div>
                    @if ($supplierStatus === 'confirmed' && $booking->pnr)
                        <div class="col-12"><div class="pt-muted small">Supplier confirmation / PNR</div><div class="fw-bold">{{ $booking->pnr }}</div></div>
                    @endif
                </div>
            </section>

            <section class="pt-card pt-content mb-4">
                <h2 class="h5 fw-bold mb-3">Reservation details</h2>
                <div class="row g-3">
                    <div class="col-sm-6"><div class="pt-muted small">Booking date</div><div class="fw-semibold">{{ $booking->booking_date ? date('d M Y', strtotime($booking->booking_date)) : '—' }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Reference</div><div class="fw-semibold">{{ $booking->booking_ref_no }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Service</div><div class="fw-semibold">{{ ucfirst($module) }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Supplier</div><div class="fw-semibold">{{ $booking->supplier ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Travel / stay start</div><div class="fw-semibold">{{ $booking->checkin ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="pt-muted small">Travel / stay end</div><div class="fw-semibold">{{ $booking->checkout ?: '—' }}</div></div>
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
                <div class="d-flex justify-content-between align-items-center gap-3"><h2 class="h5 fw-bold mb-0">Booking amount</h2><div class="h5 fw-bold mb-0">{{ $booking->currency_markup ?? $booking->currency_original ?? '' }} {{ $booking->price_markup ?? '—' }}</div></div>
                <div class="pt-muted small mt-2">Payment gateway: {{ $booking->payment_gateway ?: 'Not recorded' }} · Payment date: {{ $booking->payment_date ?: '—' }}</div>
                @if ($managedHotelPayment && $paymentStatus !== 'paid')
                    <div class="alert alert-info mt-3 mb-0">This reservation uses managed hotel inventory. Its payment will follow the existing managed-inventory process; online Stripe checkout is not available for this booking.</div>
                @elseif ($canPay)
                    <div class="border-top mt-3 pt-3">
                        <p class="mb-3">Payment has not yet been confirmed. Continue to secure checkout to complete your reservation.</p>
                        <form method="POST" action="{{ $module === 'hotels' ? route('customer.bookings.hotels.pay.stripe', $booking->booking_ref_no) : route('customer.bookings.modules.pay.stripe', [$module, $booking->booking_ref_no]) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">Pay securely with Stripe</button>
                        </form>
                    </div>
                @elseif ($paymentStatus === 'paid' && $supplierStatus === 'failed')
                    <p class="small text-danger mt-3 mb-0">You do not need to pay again. Our team will review the supplier failure and contact you.</p>
                @endif
            </section>
            <a class="btn btn-link px-0 mt-3" href="{{ route('customer.bookings') }}">← Back to my bookings</a>
        </div>
    </div>
</div>
@endsection
