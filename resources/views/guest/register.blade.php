@extends('layouts.guest.layout')

@section('content')

<div class="login-container">
    <div class="login-form">

        <h1 class="login-title">Daftar Akun Customer</h1>

        @if($errors->any())
            <div style="color: red; margin-bottom: 20px; text-align: center;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="form-input" value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="no_hp" class="form-label">Nomor WhatsApp</label>
                <input type="text" id="no_hp" name="no_hp" class="form-input" value="{{ old('no_hp') }}" required>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>

                <select id="jenis_kelamin" name="jenis_kelamin" class="form-input" required>
                    <option value="">-- Pilih --</option>

                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <button type="submit" class="btn-login">Daftar</button>
        </form>

        <div class="login-links">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
            <a href="{{ route('beranda') }}" class="back-link">← Kembali ke Beranda</a>
        </div>

    </div>
</div>

@endsection