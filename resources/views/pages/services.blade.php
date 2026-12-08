@extends('layouts.app')

@section('title', 'Services')

@section('content')

<div class="page">
    <div class="page-title">
        <div class="dot"></div>
        <h1>SERVICES</h1>
    </div>
    <div class="page-hero">
        <h1>Armada Prima Logistic</h1>
        <p>To become a leading export-import logistics company in Indonesia, offering professional, high-integrity sea and air freight services</p>
    </div>
</div>

<section class="band band-white">
    <div class="container">
        <div class="services-grid">
            <div class="service-card reveal">
                <div class="service-card-img svc-door"><img class="img" src="{{ asset('img/bea.jpeg') }}" alt="Door-to-door"></div>
                <div class="service-card-body">
                    <h3>Integrated Door-to-Door Solutions</h3>
                    <p>PT Armada Prima Logistic offers end-to-end logistics services, delivering reliable door-to-door solutions that ensure your cargo reaches its destination safely, efficiently and on time — every time.</p>
                </div>
            </div>
            <div class="service-card reveal">
                <div class="service-card-img svc-air"><img class="img" src="{{ asset('img/truck1.jpeg') }}" alt="Air and sea freight"></div>
                <div class="service-card-body">
                    <h3>Trusted Air &amp; Sea Freight Expertise</h3>
                    <p>With proven experience in air and sea freight forwarding, we specialize in handling urgent and bulk shipments with precision, secure documentation and compliance with international standards.</p>
                </div>
            </div>
            <div class="service-card reveal">
                <div class="service-card-img svc-land"><img class="img" src="{{ asset('img/paket.jpeg') }}" alt="Inland transport"></div>
                <div class="service-card-body">
                    <h3>Inland Transport</h3>
                    <p>Refers to the movement of goods across land routes such as roads or railways within a country's territory. It is essential for domestic distribution and regional mobility.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="containerser">
    <div class="left">
        <h2>Excellent Service</h2>
        <p>Delivering excellence in every shipment — reliable, responsive, and tailored to meet your logistics needs</p>
        <p>Committed to excellence, we provide seamless logistics solutions with precision, speed, and care.</p>
    </div>
    <div class="right">
        <div class="photo-card"><img src="{{ asset('img/excel1.jpeg') }}" alt=""><span>The best service</span></div>
        <div class="photo-card"><img src="{{ asset('img/excel2.jpeg') }}" alt=""><span>Professional document management</span></div>
        <div class="photo-card"><img src="{{ asset('img/excel3.jpeg') }}" alt=""><span>Excellent service</span></div>
        <div class="photo-card"><img src="{{ asset('img/excel4.jpeg') }}" alt=""><span>Good time management</span></div>
    </div>
</div>

@endsection
