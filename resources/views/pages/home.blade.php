@extends('layouts.app')
@section('title', 'Summitmill')
@section('meta_description', 'For hospitality in Mexico City, Summitmill uses Payment Tracker Hotel instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Hospitality</p>
<h1>Payment Tracker Hotel</h1>
<p>For hospitality in Mexico City, Summitmill uses Payment Tracker Hotel instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitmill keeps</h2>
<p class="lede">These six books are the operating record for Payment Tracker Hotel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Payment Tracker Hotel</h3><p>Folio, Room, Checked in, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Payment Tracker Hotel</h3><p>Guest, Folio, Nights, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitmill</h3><p>Money record, Due, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Person, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Payment Tracker Hotel</h3><p>Supplier, Pack quantity, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitmill</h3><p>Entry, Owner, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@payment-tracker-hotel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@payment-tracker-hotel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
