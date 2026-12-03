@extends('layouts.app')
@section('title', 'Silverroom')
@section('meta_description', 'Staff Performance Education at Silverroom is how a Kathmandu campus opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Education</p>
<h1>Staff Performance Education</h1>
<p>Staff Performance Education at Silverroom is how a Kathmandu campus opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverroom keeps</h2>
<p class="lede">These six books are the operating record for Staff Performance Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Performance Education</h3><p>Learner code, Course, Session date, Class note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Performance Education</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverroom</h3><p>Currency, Late fee, Approved, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Language, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Performance Education</h3><p>Ships from, Supply note, Tax number, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverroom</h3><p>Owner, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-performance-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-performance-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
