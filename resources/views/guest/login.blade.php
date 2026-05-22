@extends('layouts.guest.layout')

@section('content')

<div class="login-container">
    <div class="login-form">

        <h1 class="login-title">Masuk ke Akun</h1>

        @if(session('error'))
            <div style="color: red; margin-bottom: 20px; text-align: center;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <div class="login-links">
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
            <a href="{{ route('beranda') }}" class="back-link">← Kembali ke Beranda</a>
        </div>

    </div>
</div>

@endsection