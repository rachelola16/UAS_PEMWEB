@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/LOGO.png') }}" alt="Sleepy Panda" class="auth-logo-img">
            <h1 class="auth-title">Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Buat password baru untuk<br>
            akun Anda
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.reset') }}">
            @csrf
            
            <div class="mb-3">
                <input type="password" 
                       class="form-control" 
                       id="password" 
                       name="password" 
                       placeholder="Password Baru (min 8 karakter)"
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

            <button type="submit" class="btn btn-primary">
                Reset Password
            </button>
        </form>

        <div class="auth-footer">
            <p>Kembali ke <a href="{{ route('login') }}" class="auth-link">Login</a></p>
        </div>
    </div>
</div>
@endsection
