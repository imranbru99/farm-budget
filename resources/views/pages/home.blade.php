@extends('layouts.app')
@section('title', 'Riverpost')
@section('meta_description', 'Riverpost\'s Farm Budget is the agriculture record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Agriculture</p>
<h1>Farm Budget</h1>
<p>Riverpost\'s Farm Budget is the agriculture record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Budget</h3><p>Budget name, Period, Actual, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Budget</h3><p>Account, Contact, Credit ok, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverpost</h3><p>Money record, Payer, Method, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Person, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Budget</h3><p>Supplier, Supplier SKU, Pack quantity, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverpost</h3><p>Entry, Time, Location, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
