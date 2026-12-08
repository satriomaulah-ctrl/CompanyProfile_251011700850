@extends('layouts.app')

@section('title', 'Contacts')

@section('content')

<div class="page">
    <div class="page-title">
        <div class="dot"></div>
        <h1>CONTACT</h1>
    </div>
    <div class="page-hero">
        <h1>Let's Connect</h1>
        <p>Ready to move your business forward? Get in touch with our team for reliable logistics solutions tailored to your needs. We're here to assist you with inquiries, quotations, and partnership opportunities.</p>
    </div>
</div>

<section class="band band-soft">
    <div class="container">
        <div class="contact-info-grid">
            <div class="info-card reveal">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <h4>Email</h4>
                <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
            </div>
            <div class="info-card reveal">
                <div class="info-icon"><i class="fas fa-phone"></i></div>
                <h4>Call</h4>
                <p class="highlight">{{ config('company.phone') }}</p>
            </div>
            <div class="info-card reveal">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h4>Location</h4>
                <p class="highlight">{{ config('company.address') }}</p>
            </div>
            <div class="info-card reveal">
                <div class="info-icon"><i class="fas fa-clock"></i></div>
                <h4>Operational</h4>
                <p class="highlight">{{ config('company.hours') }}</p>
                <p>{{ config('company.days') }}</p>
            </div>
        </div>

        <div class="contact-split">
            <div class="map-wrap reveal">
                <img src="{{ asset('img/maps.png') }}" alt="Map">
            </div>

            <div class="form-wrap reveal" id="form">
                <h3>Get In Touch</h3>

                @if (session('success'))
                    <div class="success-msg show" role="status">✅ {{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="error-msg" role="alert">Please check the fields below.</div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" novalidate>
                    @csrf

                    {{-- Honeypot: do not remove, hidden by CSS --}}
                    <div class="hp" aria-hidden="true">
                        <label for="company_url">Leave empty</label>
                        <input type="text" id="company_url" name="company_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required class="{{ $errors->has('name') ? 'invalid' : '' }}">
                        @error('name') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required class="{{ $errors->has('email') ? 'invalid' : '' }}">
                        @error('email') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Description" class="{{ $errors->has('message') ? 'invalid' : '' }}">{{ old('message') }}</textarea>
                        @error('message') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="submit-btn">Send your message</button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
