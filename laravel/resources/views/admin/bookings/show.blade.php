@extends('layouts.admin')
@section('title', 'Booking '.$booking->booking_ref_no)
@section('content')
<div class="container main">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div><div class="eyebrow mb-2">{{ ucfirst($module) }} reservation</div><h1 class="page-title mb-1">Booking {{ $booking->booking_ref_no }}</h1><p class="muted mb-0">Payment verification and supplier fulfilment record.</p></div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-dark">← All bookings</a>
    </div>

    @php
        $supplierState = $bookingData['supplier_booking_status'] ?? 'not_recorded';
        $isPaid = (string) $booking->payment_status === 'paid';
        $canRetry = $isPaid && $supplierState === 'failed' && $canRetry;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat"><div class="muted small">Booking status</div><div class="stat-value">{{ ucfirst($booking->booking_status ?? 'unknown') }}</div></div></div>
        <div class="col-md-4"><div class="stat"><div class="muted small">Payment status</div><div class="stat-value">{{ ucfirst($booking->payment_status ?? 'unknown') }}</div></div></div>
        <div class="col-md-4"><div class="stat"><div class="muted small">Supplier status</div><div class="stat-value">{{ ucfirst(str_replace('_',' ',$supplierState)) }}</div></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="card-panel p-3 p-lg-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Reservation details</h2>
                <div class="row g-3">
                    <div class="col-sm-6"><div class="detail-label">Reference</div><div class="detail-value">{{ $booking->booking_ref_no }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Module / supplier</div><div class="detail-value">{{ ucfirst($module) }} / {{ $booking->supplier ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Booking date</div><div class="detail-value">{{ $booking->booking_date ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Confirmation / PNR</div><div class="detail-value">{{ $booking->pnr ?: 'Not assigned' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Travel / stay start</div><div class="detail-value">{{ $booking->checkin ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Travel / stay end</div><div class="detail-value">{{ $booking->checkout ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Total</div><div class="detail-value">{{ $booking->currency_markup ?? '' }} {{ $booking->price_markup ?? '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Booking owner ID</div><div class="detail-value">{{ $booking->user_id }}</div></div>
                </div>
            </section>

            <section class="card-panel p-3 p-lg-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Customer and traveller details</h2>
                <div class="row g-3">
                    <div class="col-sm-6"><div class="detail-label">Name</div><div class="detail-value">{{ trim(($userData['first_name'] ?? $booking->first_name ?? '').' '.($userData['last_name'] ?? $booking->last_name ?? '')) ?: '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Email</div><div class="detail-value">{{ $userData['email'] ?? $booking->email ?? '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Phone</div><div class="detail-value">{{ $booking->phone_e164 ?? $booking->phone ?? '—' }}</div></div>
                    <div class="col-sm-6"><div class="detail-label">Traveller / guest entries</div><div class="detail-value">{{ count($guestData) ?: '—' }}</div></div>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="card-panel p-3 p-lg-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Payment record</h2>
                <div class="row g-3">
                    <div class="col-6"><div class="detail-label">Payment status</div><div class="detail-value">{{ ucfirst($booking->payment_status ?? 'unknown') }}</div></div>
                    <div class="col-6"><div class="detail-label">Gateway</div><div class="detail-value">{{ $booking->payment_gateway ?? '—' }}</div></div>
                    <div class="col-12"><div class="detail-label">Gateway transaction ID</div><div class="detail-value text-break">{{ $booking->transaction_id ?? '—' }}</div></div>
                    <div class="col-12"><div class="detail-label">Payment date</div><div class="detail-value">{{ $booking->payment_date ?? ($bookingData['payment_confirmed_at'] ?? '—') }}</div></div>
                    <div class="col-12"><div class="detail-label">Checkout session</div><div class="detail-value text-break">{{ $bookingData['stripe_checkout_session_id'] ?? '—' }}</div></div>
                </div>
                @if (!$isPaid)
                    <div class="alert alert-warning small mt-3 mb-0">Payment has not been confirmed by the gateway. Do not manually mark this booking as paid.</div>
                @endif
            </section>

            <section class="card-panel p-3 p-lg-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h5 fw-bold mb-0">Booking activity</h2>
                    <span class="small muted">Latest 100 events</span>
                </div>
                @forelse ($auditEvents as $event)
                    <div class="d-flex gap-3 py-3 border-bottom">
                        <div class="small text-nowrap muted">{{ \Illuminate\Support\Carbon::parse($event->created_at)->format('d M Y, H:i:s') }}</div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $event->summary }}</div>
                            <div class="small muted">
                                {{ str_replace('.', ' · ', $event->event) }}
                                @if ($event->from_status || $event->to_status)
                                    · {{ $event->from_status ?: '—' }} → {{ $event->to_status ?: '—' }}
                                @endif
                                · {{ ucfirst($event->actor_type) }}{{ $event->actor_id ? ' #'.$event->actor_id : '' }}
                            </div>
                            @php($eventMetadata = is_string($event->metadata) ? json_decode($event->metadata, true) : (array) $event->metadata)
                            @if (!empty($eventMetadata))
                                <div class="small muted mt-1">
                                    @foreach ($eventMetadata as $key => $value)
                                        <span class="me-2">{{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="muted small mb-0">No audit events have been recorded for this booking yet. New payment and supplier lifecycle events will appear here.</p>
                @endforelse
            </section>

            <section class="card-panel p-3 p-lg-4">
                <h2 class="h5 fw-bold mb-3">Supplier fulfilment</h2>
                <div class="detail-label">Supplier booking status</div>
                <div class="detail-value mb-3">{{ ucfirst(str_replace('_',' ',$supplierState)) }}</div>
                <div class="detail-label">Supplier attempt count</div>
                <div class="detail-value mb-3">{{ $bookingData['supplier_booking_attempts'] ?? 0 }}</div>
                <div class="detail-label">Last update</div>
                <div class="detail-value mb-3">{{ $bookingData['supplier_booking_updated_at'] ?? '—' }}</div>
                @if (!empty($bookingData['supplier_booking_error']))
                    <div class="alert alert-danger small"><strong>Supplier error</strong><br>{{ $bookingData['supplier_booking_error'] }}</div>
                @endif
                @if ($supplierState === 'unknown')
                    <div class="alert alert-warning small">The supplier may have received the request. Reconcile this reference with the provider before any further submission.</div>
                @elseif ($supplierState === 'pending' || $supplierState === 'processing')
                    <div class="alert alert-info small">The supplier has not yet returned final confirmation. Check the provider before taking further action.</div>
                @elseif ($supplierState === 'not_required')
                    <div class="alert alert-success small">This booking uses TRIO-managed inventory and does not require an external supplier submission.</div>
                @endif

                @if ($canReconcile)
                    <form method="POST" action="{{ route('admin.bookings.reconcile-supplier', [$module, $booking->booking_ref_no]) }}" class="mb-3">
                        @csrf
                        <button class="btn btn-outline-primary w-100" type="submit">Check supplier status</button>
                    </form>
                    <p class="small muted mt-2">This performs a status lookup only. It does not create or retry a reservation. The button is available only where the configured adapter supports supplier status lookup.</p>
                @elseif ($isPaid && in_array($supplierState, ['processing', 'pending', 'unknown'], true))
                    <p class="small muted">Automatic status lookup is not configured for this supplier. Contact the provider using the platform booking reference; do not submit another booking until its status is confirmed.</p>
                @endif

                @if ($canRetry)
                    <form method="POST" action="{{ route('admin.bookings.retry-supplier', [$module, $booking->booking_ref_no]) }}" onsubmit="return confirm('Retry this supplier booking using the same platform reference?')">
                        @csrf
                        <button class="btn btn-primary w-100" type="submit">Retry supplier booking</button>
                    </form>
                    <p class="small muted mt-2 mb-0">Only definitive supplier failures can be retried. Payment remains recorded as paid.</p>
                @elseif ($supplierState === 'failed' && $isPaid)
                    <p class="small muted mb-0">This account can view the failure but does not have permission to retry supplier bookings.</p>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
