@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<div class="page page-left">
    <div class="page-title">
        <div class="dot"></div>
        <h1>ABOUT US</h1>
    </div>

    <div class="about-card">
        <div class="about-card-image">
            <img src="{{ asset('img/arif.png') }}" alt="Armada Prima Logistic courier">
        </div>
        <div class="about-card-content">
            <h2>Armada Prima Logistic</h2>
            <p>
                PT Armada Prima Logistic is a logistics services company established in {{ config('company.founded') }},
                specializing in international freight forwarding, both from Indonesia to overseas
                (export) and from overseas to Indonesia (import). We provide comprehensive services
                through sea freight and air freight, complete with documentation support, customs
                clearance, and tracking systems. With over six years of experience and an extensive
                international network of partners, we are ready to be your trusted partner in meeting
                your global logistics needs efficiently, legally, and securely.
            </p>
        </div>
    </div>

    <div class="divider">
        <div class="divider-line"></div>
        <div class="divider-dot"></div>
        <div class="divider-line"></div>
    </div>

    <div class="vm-section">
        <h3 class="vm-label">VISION</h3>
        <p class="vm-text">To become a leading export-import logistics company in Indonesia, offering professional, high-integrity sea and air freight services</p>

        <h3 class="vm-label vm-label-2">MISSION</h3>
        <div class="vm-mission-list">
            <p>Provide safe, fast, and efficient export-import services.</p>
            <p>Ensure smooth international shipping through proper documentation and clearance.</p>
            <p>Provide sea and air freight options according to client needs.</p>
            <p>Become a long-term partner in managing cross-border supply chains.</p>
            <p>Continuously improve services through technology and professional human resources.</p>
        </div>
    </div>
</div>

@endsection
