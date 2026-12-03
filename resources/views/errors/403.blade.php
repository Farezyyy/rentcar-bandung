@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-danger">
                <div class="card-body text-center py-5">
                    <p class="display-5 fw-bold text-danger mb-2">403</p>
                    <h1 class="h4 mb-3">Akses ditolak</h1>
                    <p class="text-muted">
                        Halaman ini hanya bisa dibuka oleh akun dengan hak akses yang sesuai.
                        Kalau kamu merasa ini keliru, masuk dengan akun yang benar.
                    </p>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Ke dashboard saya</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                    @endauth
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary">Beranda</a>
                </div>
            </div>
        </div>
    </div>
@endsection
