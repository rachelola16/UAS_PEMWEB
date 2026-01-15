@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/LOGO.png') }}" alt="Sleepy Panda" class="auth-logo-img">
            <h1 class="auth-title">Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Daftar menggunakan akun yang<br>
            sudah kamu daftarkan
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            
            <div class="mb-3">
                <input type="text" 
                       class="form-control" 
                       id="name" 
                       name="name" 
                       placeholder="Nama Lengkap"
                       value="{{ old('name') }}">
            </div>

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
                       placeholder="Password (min 8 karakter)"
                       required>
            </div>

            <div class="mb-3">
                <input type="password" 
                       class="form-control" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       placeholder="Konfirmasi Password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary" id="registerBtn" disabled style="opacity: 0.5;">
                Daftar
            </button>

            <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('login') }}'">
                Masuk
            </button>
        </form>

        <div class="auth-footer">
            <p>Sudah punya akun? <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a></p>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const registerBtn = document.getElementById('registerBtn');

    function validateForm() {
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const passwordConfirm = passwordConfirmInput.value;
        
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
        
        // Check password match
        if (password !== passwordConfirm) {
            return false;
        }
        
        return true;
    }

    function updateButtonState() {
        const isValid = validateForm();
        registerBtn.disabled = !isValid;
        registerBtn.style.opacity = isValid ? '1' : '0.5';
    }

    emailInput.addEventListener('input', updateButtonState);
    passwordInput.addEventListener('input', updateButtonState);
    passwordConfirmInput.addEventListener('input', updateButtonState);

    // Initial state
    updateButtonState();
});
</script>
@endpush
@endsection
