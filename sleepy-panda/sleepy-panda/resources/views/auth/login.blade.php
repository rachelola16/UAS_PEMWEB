@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/LOGO.png') }}" alt="Sleepy Panda" class="auth-logo-img">
            <h1 class="auth-title">Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Masuk dengan email yang<br>
            terdaftar untuk melanjutkan
        </p>

        @if($errors->has('login'))
            <div class="alert alert-danger">
                {{ $errors->first('login') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            <div class="mb-3">
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       placeholder="Email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-3">
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary" id="loginBtn">
                Masuk
            </button>

            <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('register') }}'">
                Daftar
            </button>
        </form>

        <div class="auth-footer">
            <a href="{{ route('password.request') }}" class="auth-link">Lupa password?</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const loginBtn = document.getElementById('loginBtn');

    function validateForm() {
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        
        // Check if empty
        if (!email || !password) {
            return false;
        }
        
        // Validate email format
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            return false;
        }
        
        // Check invalid domains
        const domain = email.split('@')[1];
        const invalidDomains = ['ganteng.com'];
        if (invalidDomains.includes(domain)) {
            return false;
        }
        
        // Check password length
        if (password.length < 8) {
            return false;
        }
        
        return true;
    }

    function updateButtonState() {
        const isValid = validateForm();
        loginBtn.disabled = !isValid;
        loginBtn.style.opacity = isValid ? '1' : '0.5';
    }

    emailInput.addEventListener('input', updateButtonState);
    passwordInput.addEventListener('input', updateButtonState);

    // Initial state
    updateButtonState();
});
</script>
@endpush
@endsection
