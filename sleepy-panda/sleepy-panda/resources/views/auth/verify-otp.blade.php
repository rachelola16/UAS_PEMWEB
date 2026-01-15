@extends('layouts.app')

@section('title', 'Verifikasi OTP')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/LOGO.png') }}" alt="Sleepy Panda" class="auth-logo-img">
            <h1 class="auth-title">Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Masukan kode OTP yang telah<br>
            dikirim ke email Anda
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

        <form method="POST" action="{{ route('password.verify.submit') }}">
            @csrf
            
            <div class="mb-3">
                <input type="text" 
                       class="form-control text-center" 
                       id="otp" 
                       name="otp" 
                       placeholder="Masukan Kode OTP"
                       maxlength="6"
                       style="font-size: 24px; letter-spacing: 10px;"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Verifikasi
            </button>
        </form>

        <div class="auth-footer">
            <p>Tidak menerima kode? <a href="{{ route('password.request') }}" class="auth-link">Kirim ulang</a></p>
        </div>
    </div>
</div>
@endsection
