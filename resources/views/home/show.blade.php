@extends('layouts.app')

@section('title', $mobil->merek.' '.$mobil->nama)

@section('content')
    <div class="mb-3 small">
        <a href="{{ route('home') }}" class="text-decoration-none">&larr; Kembali ke katalog</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                @if ($mobil->foto)
                    <img src="{{ Storage::url($mobil->foto) }}" alt="{{ $mobil->merek }} {{ $mobil->nama }}" class="card-img-top car-photo">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-secondary-subtle text-muted"
                         style="height: 320px">
                        Foto mobil belum tersedia
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    @php
                        $warna = ['tersedia' => 'success', 'disewa' => 'primary', 'perawatan' => 'secondary'][$mobil->status] ?? 'secondary';
                    @endphp

                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <h1 class="h4 mb-1">{{ $mobil->merek }} {{ $mobil->nama }}</h1>
                            <p class="text-muted small mb-0">{{ $mobil->category->nama }} &middot; {{ $mobil->tahun }}</p>
                        </div>
                        <span class="badge text-bg-{{ $warna }}">{{ $mobil->status }}</span>
                    </div>

                    <hr>

                    <p class="mb-1">
                        <span class="h4 fw-bold">Rp {{ number_format($mobil->harga_per_hari, 0, ',', '.') }}</span>
                        <span class="text-muted small">/hari</span>
                    </p>
                    <p class="text-muted small">Harga belum termasuk bahan bakar dan sopir.</p>

                    <dl class="row small mb-4">
                        <dt class="col-5">Plat nomor</dt>
                        <dd class="col-7">{{ $mobil->plat_nomor }}</dd>

                        <dt class="col-5">Transmisi</dt>
                        <dd class="col-7 text-capitalize">{{ $mobil->transmisi }}</dd>

                        <dt class="col-5">Kapasitas</dt>
                        <dd class="col-7">{{ $mobil->kapasitas }} penumpang</dd>

                        <dt class="col-5">Tahun</dt>
                        <dd class="col-7">{{ $mobil->tahun }}</dd>

                        <dt class="col-5">Status</dt>
                        <dd class="col-7 text-capitalize">{{ $mobil->status }}</dd>
                    </dl>

                    {{-- Hanya mobil berstatus tersedia yang bisa dibooking --}}
                    @if ($mobil->status === 'tersedia')
                        <a href="{{ route('user.rentals.create', $mobil) }}" class="btn btn-primary btn-lg w-100">Sewa sekarang</a>
                        <p class="text-muted small mt-2 mb-0">
                            @guest
                                Kamu akan diminta masuk dulu, lalu kembali ke form booking ini.
                            @else
                                Tanggal yang sudah dipakai penyewa lain akan ditolak otomatis.
                            @endguest
                        </p>
                    @else
                        <button type="button" class="btn btn-secondary btn-lg w-100" disabled>Tidak tersedia</button>
                        <p class="text-muted small mt-2 mb-0">
                            Mobil ini sedang {{ $mobil->status === 'disewa' ? 'disewa' : 'dalam perawatan' }}.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
