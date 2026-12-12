@extends('layouts.customer')
@section('title', 'My account')
@section('content')
<div class="container pt-main">
    <div class="row g-4">
        <div class="col-lg-3">@include('customer.partials.sidebar')</div>
        <div class="col-lg-9">
            <div class="mb-4"><div class="pt-eyebrow mb-2">Your account</div><h1 class="pt-title mb-1">Welcome back, {{ auth()->user()->first_name }}</h1><p class="pt-muted mb-0">Here’s an overview of your travel account.</p></div>
            <div class="row g-3 mb-4">
                <div class="col-md-4"><div class="pt-stat"><div class="pt-stat-label mb-2">Wallet balance</div><div class="pt-stat-value">{{ $summary['currency'] }} {{ number_format((float) $summary['balance'], 2) }}</div><a class="small fw-semibold" href="{{ route('customer.wallet') }}">View wallet</a></div></div>
                <div class="col-md-4"><div class="pt-stat"><div class="pt-stat-label mb-2">Total bookings</div><div class="pt-stat-value">{{ $summary['total_bookings'] }}</div><a class="small fw-semibold" href="{{ route('customer.bookings') }}">View bookings</a></div></div>
                <div class="col-md-4"><div class="pt-stat"><div class="pt-stat-label mb-2">Awaiting payment</div><div class="pt-stat-value">{{ $summary['pending_payments'] }}</div><a class="small fw-semibold" href="{{ route('customer.bookings') }}">Review bookings</a></div></div>
            </div>
            <div class="pt-card pt-content">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div><h2 class="h5 fw-bold mb-1">Your account details</h2><p class="pt-muted small mb-0">Keep your contact information up to date for booking updates.</p></div>
                    <a class="btn btn-primary" href="{{ route('customer.profile') }}">Update profile</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
