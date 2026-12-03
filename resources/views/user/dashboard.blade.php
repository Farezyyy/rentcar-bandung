@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard Pelanggan</h1>
            <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}.</p>
        </div>
        <span class="badge text-bg-info fs-6">Pelanggan</span>
    </div>

    <div class="row row-cols-1 row-cols-sm-3 g-3 mb-4">
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Total booking</p>
                    <p class="display-6 mb-0">{{ $totalRental }}</p>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Sedang aktif</p>
                    <p class="display-6 mb-0 text-primary">{{ $rentalBerjalan }}</p>
                    <span class="small text-muted">status dikonfirmasi / berjalan</span>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Total pengeluaran</p>
                    <p class="h4 mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                    <span class="small text-muted">pembayaran yang sudah diverifikasi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Sewa mobil</h2>
                    <ul class="mb-0 ps-3">
                        <li><a href="{{ route('home') }}" class="text-decoration-none">Katalog &amp; detail mobil</a></li>
                        <li><a href="{{ route('user.rentals.index') }}" class="text-decoration-none">Riwayat sewa saya</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Akun</h2>
                    <p class="small text-muted">
                        Nama: {{ auth()->user()->name }}<br>
                        Email: {{ auth()->user()->email }}<br>
                        No. HP: {{ auth()->user()->no_hp ?: 'belum diisi' }}
                    </p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Ubah profil</a>
                </div>
            </div>
        </div>
    </div>
@endsection
