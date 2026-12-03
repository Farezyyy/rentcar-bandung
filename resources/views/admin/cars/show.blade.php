@extends('layouts.app')

@section('title', 'Detail Mobil')

@section('content')
    @include('admin.partials.menu')

    <div class="mb-3 small">
        <a href="{{ route('admin.cars.index') }}" class="text-decoration-none">&larr; Kembali ke daftar mobil</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                @if ($mobil->foto)
                    <img src="{{ Storage::url($mobil->foto) }}" alt="{{ $mobil->nama }}" class="card-img-top car-photo">
                @endif
                <div class="card-body">
                    <h1 class="h5 mb-1">{{ $mobil->merek }} {{ $mobil->nama }}</h1>
                    <p class="text-muted small mb-3">{{ $mobil->category->nama }} &middot; {{ $mobil->plat_nomor }}</p>

                    @php
                        $warna = ['tersedia' => 'success', 'disewa' => 'primary', 'perawatan' => 'secondary'][$mobil->status] ?? 'secondary';
                    @endphp
                    <span class="badge text-bg-{{ $warna }}">{{ $mobil->status }}</span>

                    <div class="mt-4">
                        <a href="{{ route('admin.cars.edit', $mobil) }}" class="btn btn-warning btn-sm">Ubah</a>
                        <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary btn-sm">Daftar</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted mb-3">Spesifikasi</h2>
                    <dl class="row mb-0 small">
                        <dt class="col-5">Kategori</dt>
                        <dd class="col-7">{{ $mobil->category->nama }}</dd>

                        <dt class="col-5">Merek</dt>
                        <dd class="col-7">{{ $mobil->merek }}</dd>

                        <dt class="col-5">Nama</dt>
                        <dd class="col-7">{{ $mobil->nama }}</dd>

                        <dt class="col-5">Plat nomor</dt>
                        <dd class="col-7">{{ $mobil->plat_nomor }}</dd>

                        <dt class="col-5">Tahun</dt>
                        <dd class="col-7">{{ $mobil->tahun }}</dd>

                        <dt class="col-5">Transmisi</dt>
                        <dd class="col-7 text-capitalize">{{ $mobil->transmisi }}</dd>

                        <dt class="col-5">Kapasitas</dt>
                        <dd class="col-7">{{ $mobil->kapasitas }} orang</dd>

                        <dt class="col-5">Harga per hari</dt>
                        <dd class="col-7">Rp {{ number_format($mobil->harga_per_hari, 0, ',', '.') }}</dd>

                        <dt class="col-5">Jumlah rental</dt>
                        <dd class="col-7">{{ $mobil->rentals()->count() }} transaksi</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
