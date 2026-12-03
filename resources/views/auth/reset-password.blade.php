@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
    <h1 class="h4 fw-bold mb-1">Buat password baru</h1>
    <p class="text-muted small mb-4">Minimal 8 karakter. Setelah disimpan, password lama tidak berlaku.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- Token dari tautan email; dipakai server untuk membuktikan tautan ini sah --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password baru</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Ulangi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan password baru</button>
    </form>
@endsection
