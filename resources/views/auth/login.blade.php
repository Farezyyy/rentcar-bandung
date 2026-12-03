@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h1 class="h4 fw-bold mb-1">Masuk ke akun</h1>
    <p class="text-muted small mb-4">Gunakan email dan password yang kamu daftarkan.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                   {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>

    <div class="d-flex justify-content-between mt-4 small">
        <a href="{{ route('password.request') }}" class="text-decoration-none">Lupa password?</a>
        <a href="{{ route('register') }}" class="text-decoration-none">Belum punya akun? Daftar</a>
    </div>
@endsection
