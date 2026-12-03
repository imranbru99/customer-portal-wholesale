@extends('layouts.app')
@section('title', 'Umberbarn')
@section('meta_description', 'Open Umberbarn when the warehouse in Berlin needs Customer Portal Wholesale handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Wholesale</p>
<h1>Customer Portal Wholesale</h1>
<p>Open Umberbarn when the warehouse in Berlin needs Customer Portal Wholesale handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Umberbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Umberbarn keeps</h2>
<p class="lede">These six books are the operating record for Customer Portal Wholesale. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Portal Wholesale</h3><p>Order number, Account, Priority, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Portal Wholesale</h3><p>Account, Contact, Channel, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umberbarn</h3><p>Currency, Approved, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Station, Skill, Crew note, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Portal Wholesale</h3><p>Supplier SKU, Next delivery, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umberbarn</h3><p>Witness, Visible to the team, Extra note, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Umberbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-portal-wholesale.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-portal-wholesale.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
