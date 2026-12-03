@extends('layouts.app')
@section('title', 'Civicline')
@section('meta_description', 'Document Manager Transport at Civicline is how a Mexico City fleet opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Transport</p>
<h1>Document Manager Transport</h1>
<p>Document Manager Transport at Civicline is how a Mexico City fleet opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicline keeps</h2>
<p class="lede">These six books are the operating record for Document Manager Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Document Manager Transport</h3><p>Unit, Plate, Delivered, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Document Manager Transport</h3><p>Account, Contact, Credit ok, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicline</h3><p>Money record, Payer, Issued, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Person, Role title, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Document Manager Transport</h3><p>Supplier, Item, Pack quantity, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicline</h3><p>Entry, Happened, Location, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@document-manager-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@document-manager-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
