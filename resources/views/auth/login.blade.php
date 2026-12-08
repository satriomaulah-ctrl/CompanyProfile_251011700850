@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-wrap">
    <div class="login-card">
        <h2>Admin Login</h2>
        <p class="sub">Sign in to manage shipments and messages</p>

        <form action="{{ route('login.proses') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@armadaprima-logistic.com"
                       autocomplete="username" autofocus required class="{{ $errors->has('email') ? 'invalid' : '' }}">
                @error('email') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="pw-wrap">
                    <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password" required class="{{ $errors->has('password') ? 'invalid' : '' }}">
                    <button type="button" class="pw-toggle" id="pwToggle" aria-label="Show password"><i class="fas fa-eye"></i></button>
                </div>
                @error('password') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label>

            <button type="submit" class="submit-btn">Login</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">← Back to website</a>
    </div>
</div>
<script>
    document.getElementById('pwToggle').addEventListener('click', function () {
        var i = document.getElementById('password');
        i.type = i.type === 'password' ? 'text' : 'password';
    });
</script>
@endsection
