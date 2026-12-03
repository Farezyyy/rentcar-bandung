@extends('layouts.app')

@section('title', 'Rental #'.$rental->id)

@section('content')
    @include('admin.partials.menu')

    <div class="mb-3 small">
        <a href="{{ route('admin.rentals.index') }}" class="text-decoration-none">&larr; Kembali ke daftar rental</a>
    </div>

    @php($warna = \App\Models\Rental::WARNA[$rental->status] ?? 'secondary')

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h1 class="h5 mb-1">Rental #{{ $rental->id }}</h1>
                            <p class="text-muted small mb-0">Dibuat {{ $rental->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <span class="badge text-bg-{{ $warna }} fs-6">{{ $rental->status }}</span>
                    </div>

                    <h2 class="h6 text-uppercase text-muted mb-2">Penyewa</h2>
                    <p class="small mb-3">
                        <strong>{{ $rental->user->name }}</strong><br>
                        {{ $rental->user->email }} &middot; {{ $rental->user->no_hp ?: 'no HP belum diisi' }}
                    </p>

                    <h2 class="h6 text-uppercase text-muted mb-2">Mobil</h2>
                    <p class="small mb-3">
                        <strong>{{ $rental->car->merek }} {{ $rental->car->nama }}</strong>
                        ({{ $rental->car->plat_nomor }})<br>
                        {{ $rental->car->category->nama }} &middot;
                        <span class="text-capitalize">{{ $rental->car->transmisi }}</span> &middot;
                        Rp {{ number_format($rental->car->harga_per_hari, 0, ',', '.') }}/hari
                    </p>

                    <h2 class="h6 text-uppercase text-muted mb-2">Rincian</h2>
                    <dl class="row small mb-0">
                        <dt class="col-5">Tanggal mulai</dt>
                        <dd class="col-7">{{ $rental->tanggal_mulai->format('d M Y') }}</dd>

                        <dt class="col-5">Tanggal selesai</dt>
                        <dd class="col-7">{{ $rental->tanggal_selesai->format('d M Y') }}</dd>

                        <dt class="col-5">Total hari</dt>
                        <dd class="col-7">{{ $rental->total_hari }} hari</dd>

                        <dt class="col-5">Total harga</dt>
                        <dd class="col-7 fw-semibold">Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</dd>

                        <dt class="col-5">Catatan penyewa</dt>
                        <dd class="col-7">{{ $rental->catatan ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted mb-3">Ubah status</h2>

                    @forelse ($rental->statusBerikutnya() as $tujuan)
                        <form method="POST" action="{{ route('admin.rentals.status', $rental) }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="status" value="{{ $tujuan }}">
                            <button type="submit"
                                    class="btn btn-sm mb-2 {{ $tujuan === 'dibatalkan' ? 'btn-outline-danger' : 'btn-outline-primary' }}">
                                Tandai {{ $tujuan }}
                            </button>
                        </form>
                    @empty
                        <p class="text-muted small mb-0">
                            Status "{{ $rental->status }}" sudah final, tidak ada perpindahan status lain.
                        </p>
                    @endforelse

                    <hr>

                    <h2 class="h6 text-uppercase text-muted mb-2">Pembayaran</h2>
                    @if ($rental->payment)
                        <p class="small mb-0">
                            Rp {{ number_format($rental->payment->jumlah, 0, ',', '.') }}
                            via {{ $rental->payment->metode }} &middot;
                            status <strong>{{ $rental->payment->status }}</strong>
                        </p>
                    @else
                        <p class="text-muted small mb-0">Belum ada pembayaran.</p>
                    @endif

                    <hr>

                    <a href="{{ route('admin.rentals.edit', $rental) }}" class="btn btn-warning btn-sm">Ubah data</a>
                    <form action="{{ route('admin.rentals.destroy', $rental) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus rental ini? Pembayarannya juga ikut terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
