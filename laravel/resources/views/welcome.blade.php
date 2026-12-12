@extends('layouts.storefront')

@section('title', 'Discover your next journey')
@section('description', 'Explore flights, hotels, tours and car rentals. Find the right trip and book with confidence.')

@section('content')
<main>
    <section class="home-hero">
        <div class="hero-orb hero-orb-one"></div><div class="hero-orb hero-orb-two"></div>
        <div class="site-container hero-content">
            <div class="hero-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> YOUR JOURNEY STARTS HERE</span>
                <h1>Go beyond the <em>ordinary.</em></h1>
                <p class="hero-lead">Find your next stay, flight or unforgettable experience — all in one place.</p>
                <div class="hero-points"><span><b>✓</b> More ways to explore</span><span><b>✓</b> Clear booking details</span><span><b>✓</b> Support when you need it</span></div>
                <a class="hero-link" href="#services">Explore travel services <span aria-hidden="true">↓</span></a>
            </div>
            <div class="hero-art" aria-label="Abstract landscape inspired by travel">
                <div class="art-sun"></div><div class="art-mountain art-mountain-back"></div><div class="art-mountain art-mountain-front"></div><div class="art-water"></div>
                <div class="art-stamp"><span>THE WORLD</span><strong>IS<br>WAITING</strong><small>Make it yours.</small></div>
                <div class="art-caption"><span class="caption-mark">✳</span><span><strong>New places.</strong><small>New perspectives.</small></span></div>
            </div>
        </div>
        <div class="hero-bottom-line"></div>
    </section>
    <section class="services-section" id="services">
        <div class="site-container">
            <div class="section-heading"><div><span class="eyebrow eyebrow-dark">ONE PLACE, MANY POSSIBILITIES</span><h2>Where would you like to go?</h2></div><p>Choose the kind of journey you have in mind. We’re bringing your travel essentials together.</p></div>
            <div class="service-grid">
                <article class="service-card service-flight"><div class="service-icon" aria-hidden="true">↗</div><span class="service-number">01 / GET THERE</span><h3>Flights</h3><p>Find routes and plan your next trip, near or far.</p><span class="service-status">Flight booking experience coming next</span></article>
                <article class="service-card service-hotel"><div class="service-icon" aria-hidden="true">⌂</div><span class="service-number">02 / STAY AWHILE</span><h3>Hotels</h3><p>Discover places to stay for every kind of getaway.</p><span class="service-status">Hotel discovery experience coming next</span></article>
                <article class="service-card service-tour"><div class="service-icon" aria-hidden="true">✳</div><span class="service-number">03 / EXPERIENCE MORE</span><h3>Tours</h3><p>Explore destinations through memorable experiences.</p><span class="service-status">Tour discovery experience coming next</span></article>
                <article class="service-card service-car"><div class="service-icon" aria-hidden="true">⌁</div><span class="service-number">04 / TAKE THE ROAD</span><h3>Car rentals</h3><p>Choose the freedom to explore at your own pace.</p><span class="service-status">Car rental experience coming next</span></article>
            </div>
        </div>
    </section>
    <section class="confidence-section" id="why-us"><div class="site-container confidence-inner"><div><span class="eyebrow">TRAVEL WITH CLARITY</span><h2>Good journeys begin with a little more confidence.</h2></div><div class="confidence-items"><div><span>01</span><h3>One place to plan</h3><p>Bring the essentials of your trip together without the clutter.</p></div><div><span>02</span><h3>Clear booking details</h3><p>Keep your itinerary and booking information easy to find.</p></div><div><span>03</span><h3>Support along the way</h3><p>Get help when you need a hand with your travel plans.</p></div></div></div></section>
    <section class="closing-section"><div class="site-container closing-inner"><div><span class="eyebrow eyebrow-dark">READY WHEN YOU ARE</span><h2>Your next story is out there.</h2><p>Start exploring and make room for something new.</p></div><a href="#services" class="closing-button">Explore services <span>↗</span></a></div></section>
</main>
@endsection
