@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
        <label><i class="fas fa-user mr-1"></i> Username atau Email</label>
        <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" placeholder="Masukkan username atau email" value="{{ old('username') }}" required autofocus>
        @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label><i class="fas fa-lock mr-1"></i> Password</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Masukkan password" required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="custom-control custom-checkbox mb-3">
        <input class="custom-control-input" type="checkbox" name="remember" id="remember">
        <label class="custom-control-label" for="remember">Ingat saya</label>
    </div>
    <button type="submit" class="btn btn-primary btn-block btn-login">
        <i class="fas fa-sign-in-alt mr-1"></i> Masuk
    </button>
</form>
<div class="text-center mt-3">
    <small class="text-muted">&copy; {{ date('Y') }} POS Supermarket</small>
</div>
<hr class="my-3">
<div class="text-center">
    <a href="{{ route('manual.index') }}" class="text-decoration-none" style="color:#0d6efd; font-size:0.9rem; font-weight:600;">
        <i class="fas fa-book mr-1"></i>Baca Panduan Pengguna (Manual Book)
    </a>
</div>
@endsection
