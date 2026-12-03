@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')
    <h1 class="h4 fw-bold mb-1">Lupa password?</h1>
    <p class="text-muted small mb-4">
        Masukkan email akunmu. Kami kirim tautan untuk membuat password baru.
    </p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Kirim tautan reset</button>
    </form>

    <p class="text-center small mt-4 mb-0">
        <a href="{{ route('login') }}" class="text-decoration-none">Kembali ke halaman masuk</a>
    </p>
@endsection
