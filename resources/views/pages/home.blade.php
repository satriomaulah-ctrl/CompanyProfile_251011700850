@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-img-wrap" style="background-image:url('{{ asset('img/bgtruck.jpeg') }}')">
        <div class="hero-content">
            <h1>Reliable and Trustworthy Delivery</h1>
            <p>We understand the importance of timeliness, legal certainty and cost efficiency in international logistics. Therefore, PT Armada Prima Logistic is committed to being your strategic partner in the export and import of goods by sea and air – with fast, legal, and guaranteed service.</p>
            <a href="{{ route('track') }}" class="btn-hero">Track Delivery</a>
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section id="services" class="band">
    <div class="services-grid-3">
        <div class="service-item reveal">
            <div class="service-icon"><i class="fas fa-box"></i></div>
            <div>
                <h3>Door-to-Door Service</h3>
                <p>Door-to-door service is a delivery or logistics method where goods are picked up directly from the sender's location (such as a home, office or warehouse) and delivered straight to the recipient's address without the need for the sender or receiver to visit any shipping terminal.</p>
            </div>
        </div>
        <div class="service-item reveal">
            <div class="service-icon"><i class="fas fa-shipping-fast"></i></div>
            <div>
                <h3>Excellent Service</h3>
                <p>We provide reliable delivery services that ensure your goods arrive safely and on time – every time.</p>
            </div>
        </div>
        <div class="service-item reveal">
            <div class="service-icon"><i class="fas fa-plane"></i></div>
            <div>
                <h3>Reliable Air Delivery</h3>
                <p>Experience premium air freight solutions tailored for speed, safety and precision. Our professional team ensures your cargo is handled with the highest standards, offering fast, secure and reliable delivery to any global destination. Perfect for time-sensitive shipments, we provide end-to-end service with real-time tracking and dedicated support.</p>
            </div>
        </div>
    </div>
</section>

{{-- EXCELLENT SERVICE --}}
<section id="excellent" class="band band-soft">
    <div class="section-label">Our Process</div>
    <div class="section-title">Excellent Service</div>
    <div class="section-sub">Driven by Commitment, Delivered with Excellence</div>
    <div class="section-divider"><div class="dot"></div><div class="line"></div></div>

    <div class="steps-grid">
        <div class="step-item reveal">
            <div class="step-num">1</div>
            <h3>End-to-End Reliability</h3>
            <p>We ensure consistent, dependable service from pick-up to delivery — because your shipment deserves nothing less than excellence.</p>
        </div>
        <div class="step-item reveal">
            <div class="step-num">2</div>
            <h3>Precision in Every Move</h3>
            <p>Our logistics operations are built on accuracy and attention to detail, ensuring your goods arrive safely and on schedule.</p>
        </div>
        <div class="step-item reveal">
            <div class="step-num">3</div>
            <h3>Customer-Centered Approach</h3>
            <p>We listen, respond, and adapt — delivering flexible logistics solutions that match your unique business needs.</p>
        </div>
        <div class="step-item reveal">
            <div class="step-num">4</div>
            <h3>Speed with Assurance</h3>
            <p>Fast doesn't mean risky. We combine speed and security to move your cargo efficiently without compromise.</p>
        </div>
    </div>
</section>

{{-- ADVANTAGES --}}
<section id="advantages" class="band band-blue">
    <div class="section-title light">Our Advantages</div>
    <div class="adv-grid">
        <div class="adv-card reveal">
            <h3>Integrated Door-to-Door Solutions</h3>
            <hr>
            <p>PT Armada Prima Logistic offers end-to-end logistics services, delivering reliable door-to-door solutions that ensure your cargo reaches its destination safely, efficiently and on time – every time.</p>
        </div>
        <div class="adv-card reveal">
            <h3>Trusted Air &amp; Sea Freight Expertise</h3>
            <hr>
            <p>With proven experience in air and sea freight forwarding, we specialize in handling urgent and bulk shipments with precision, secure documentation and compliance with international standards.</p>
        </div>
        <div class="adv-card reveal">
            <h3>Commitment to Service Excellence</h3>
            <hr>
            <p>Driven by professionalism and customer focus, we are committed to providing responsive, flexible and solution-oriented logistics services that support the success of your business.</p>
        </div>
    </div>
</section>

@endsection
