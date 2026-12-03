@extends('layouts.guest')

@section('title', 'Verifikasi Email')

@section('content')
    <h1 class="h4 fw-bold mb-2">Verifikasi email</h1>

    <p class="text-muted small mb-3">
        Kami mengirim tautan verifikasi ke alamat emailmu. Buka tautan itu untuk
        mengaktifkan akun. Belum menerima email? Kirim ulang lewat tombol di bawah.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small" role="alert">
            Tautan verifikasi baru sudah dikirim ke email yang kamu daftarkan.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary w-100">Kirim ulang email verifikasi</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-link btn-sm w-100 text-muted">Keluar</button>
    </form>
@endsection
