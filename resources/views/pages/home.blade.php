@extends('layouts.app')
@section('title', 'Pioneerandco')
@section('meta_description', 'For healthcare in Manila, Pioneerandco uses Clinic Survey instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Manila · Healthcare</p>
<h1>Clinic Survey</h1>
<p>For healthcare in Manila, Pioneerandco uses Clinic Survey instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Survey. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Survey</h3><p>Chart, Clinician, Fee, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Survey</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerandco</h3><p>Reference, Currency, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Phone, Review, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Survey</h3><p>Supplier SKU, Lead days, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerandco</h3><p>File reference, Minutes, Next step, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-survey.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-survey.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
