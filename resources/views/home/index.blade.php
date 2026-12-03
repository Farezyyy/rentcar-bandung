@extends('layouts.app')

@section('title', 'Sewa Mobil Bandung')

@section('content')
    {{-- Bagian pembuka: hanya tampil di halaman pertama tanpa filter --}}
    @if ($mobil->onFirstPage() && $filter['q'] === '' && ! $filter['kategori'] && ! $filter['transmisi'] && ! $filter['kapasitas'] && $filter['harga_min'] === null && $filter['harga_max'] === null)
        <section class="hero rounded-4 p-4 p-lg-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h1 class="display-6 fw-bold mb-2">Sewa mobil di Bandung, tanpa bentrok jadwal.</h1>
                    <p class="lead mb-0">
                        Pilih mobil, tentukan tanggal, dan sistem menolak otomatis kalau tanggalnya
                        sudah dipakai penyewa lain.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-light fw-semibold px-4 mb-2 mb-lg-0">Buat akun</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light px-4">Masuk</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-light fw-semibold px-4">Dashboard saya</a>
                    @endguest
                </div>
            </div>
        </section>
    @endif

    {{-- Form filter: method GET supaya hasil filter bisa di-bookmark/di-share --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('home') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-lg-3">
                    <label for="q" class="form-label small mb-1">Cari mobil</label>
                    <input type="search" id="q" name="q" value="{{ $filter['q'] }}"
                           class="form-control" placeholder="Merek atau nama">
                </div>

                <div class="col-sm-6 col-lg-2">
                    <label for="kategori" class="form-label small mb-1">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" @selected($filter['kategori'] == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-4 col-lg-2">
                    <label for="transmisi" class="form-label small mb-1">Transmisi</label>
                    <select id="transmisi" name="transmisi" class="form-select">
                        <option value="">Semua</option>
                        <option value="manual" @selected($filter['transmisi'] === 'manual')>Manual</option>
                        <option value="automatic" @selected($filter['transmisi'] === 'automatic')>Automatic</option>
                    </select>
                </div>

                <div class="col-sm-4 col-lg-2">
                    <label for="kapasitas" class="form-label small mb-1">Min. kapasitas</label>
                    <select id="kapasitas" name="kapasitas" class="form-select">
                        <option value="">Semua</option>
                        @foreach ([4, 5, 7] as $jumlah)
                            <option value="{{ $jumlah }}" @selected($filter['kapasitas'] == $jumlah)>{{ $jumlah }} orang</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-4 col-lg-3">
                    <label class="form-label small mb-1">Harga per hari (Rp)</label>
                    <div class="input-group">
                        <input type="number" name="harga_min" min="0" step="50000"
                               value="{{ $filter['harga_min'] }}" class="form-control" placeholder="Min">
                        <span class="input-group-text">–</span>
                        <input type="number" name="harga_max" min="0" step="50000"
                               value="{{ $filter['harga_max'] }}" class="form-control" placeholder="Max">
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-primary">Terapkan filter</button>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0">Katalog mobil</h2>
        @if ($mobil->total() > 0)
            <p class="text-muted small mb-0">
                Menampilkan {{ $mobil->firstItem() }}–{{ $mobil->lastItem() }} dari {{ $mobil->total() }} mobil
            </p>
        @endif
    </div>

    @if ($mobil->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <p class="mb-1 fw-semibold">Tidak ada mobil yang cocok dengan filter.</p>
                <p class="text-muted small mb-3">Coba longgarkan harga, atau hapus kata kunci.</p>
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">Reset filter</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($mobil as $item)
                @php
                    $warna = ['tersedia' => 'success', 'disewa' => 'primary', 'perawatan' => 'secondary'][$item->status] ?? 'secondary';
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        @if ($item->foto)
                            <img src="{{ Storage::url($item->foto) }}" alt="{{ $item->merek }} {{ $item->nama }}" class="card-img-top car-photo">
                        @else
                            <div class="car-photo d-flex align-items-center justify-content-center bg-secondary-subtle text-muted small">
                                Tanpa foto
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h3 class="h6 mb-0">{{ $item->merek }} {{ $item->nama }}</h3>
                                <span class="badge text-bg-{{ $warna }}">{{ $item->status }}</span>
                            </div>

                            <p class="text-muted small mb-2">{{ $item->category->nama }} &middot; {{ $item->tahun }}</p>

                            <p class="small text-muted mb-3">
                                <span class="text-capitalize">{{ $item->transmisi }}</span> &middot;
                                {{ $item->kapasitas }} penumpang
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-semibold">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}</span>
                                    <span class="text-muted small">/hari</span>
                                </div>
                                <a href="{{ route('cars.show', $item) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $mobil->links() }}</div>
    @endif
@endsection
