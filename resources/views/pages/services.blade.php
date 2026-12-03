@extends('layouts.app')
@section('title', 'Farm Budget')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Riverpost\'s Farm Budget is the agriculture record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Budget</h3><p>Budget name, Period, Actual, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Budget</h3><p>Account, Contact, Credit ok, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverpost</h3><p>Money record, Payer, Method, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Person, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Budget</h3><p>Supplier, Supplier SKU, Pack quantity, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverpost</h3><p>Entry, Time, Location, What happened</p></div></a></div>
</div></section>
@endsection
