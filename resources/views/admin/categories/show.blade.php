@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
    @include('admin.partials.menu')

    <div class="mb-3 small">
        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">&larr; Kembali ke daftar kategori</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h1 class="h5 mb-3">{{ $kategori->nama }}</h1>
                    <dl class="row mb-0 small">
                        <dt class="col-5">Deskripsi</dt>
                        <dd class="col-7">{{ $kategori->deskripsi ?: '—' }}</dd>
                        <dt class="col-5">Jumlah mobil</dt>
                        <dd class="col-7">{{ $kategori->cars_count }} unit</dd>
                        <dt class="col-5">Dibuat</dt>
                        <dd class="col-7">{{ $kategori->created_at->format('d M Y H:i') }}</dd>
                    </dl>

                    <div class="mt-3">
                        <a href="{{ route('admin.categories.edit', $kategori) }}" class="btn btn-warning btn-sm">Ubah</a>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">Daftar</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted mb-3">Mobil di kategori ini</h2>

                    @if ($kategori->cars->isEmpty())
                        <p class="text-muted small mb-0">Belum ada mobil di kategori ini.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($kategori->cars as $mobil)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>{{ $mobil->merek }} {{ $mobil->nama }} &middot; {{ $mobil->plat_nomor }}</span>
                                    <a href="{{ route('admin.cars.show', $mobil) }}" class="btn btn-outline-secondary btn-sm">Lihat</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
