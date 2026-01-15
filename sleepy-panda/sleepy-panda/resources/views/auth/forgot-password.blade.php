@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/LOGO.png') }}" alt="Sleepy Panda" class="auth-logo-img">
            <h1 class="auth-title">Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Masukan email akun yang<br>
            sudah kamu daftarkan
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" id="forgotForm">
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

            <button type="submit" class="btn btn-primary" id="resetBtn">
                Reset Password
            </button>
        </form>

        <div class="auth-footer">
            <a href="{{ route('login') }}" class="auth-link">Lupa password?</a>
            <p class="mt-3">Kembali ke <a href="{{ route('login') }}" class="auth-link">Login</a></p>
        </div>
    </div>
</div>
@endsection
