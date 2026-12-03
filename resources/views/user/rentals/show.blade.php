@extends('layouts.app')

@section('title', 'Detail Booking #'.$rental->id)

@section('content')
    <div class="mb-3 small">
        <a href="{{ route('user.dashboard') }}" class="text-decoration-none">&larr; Kembali ke dashboard</a>
    </div>

    @php
        $warna = [
            'menunggu' => 'warning',
            'dikonfirmasi' => 'info',
            'berjalan' => 'primary',
            'selesai' => 'success',
            'dibatalkan' => 'secondary',
        ][$rental->status] ?? 'secondary';
    @endphp

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h1 class="h5 mb-1">Booking #{{ $rental->id }}</h1>
                            <p class="text-muted small mb-0">Dibuat {{ $rental->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <span class="badge text-bg-{{ $warna }} fs-6">{{ $rental->status }}</span>
                    </div>

                    <dl class="row small mb-0">
                        <dt class="col-5">Mobil</dt>
                        <dd class="col-7">
                            <a href="{{ route('cars.show', $rental->car) }}" class="text-decoration-none">
                                {{ $rental->car->merek }} {{ $rental->car->nama }}
                            </a>
                            <span class="text-muted">({{ $rental->car->plat_nomor }})</span>
                        </dd>

                        <dt class="col-5">Tanggal mulai</dt>
                        <dd class="col-7">{{ $rental->tanggal_mulai->format('d M Y') }}</dd>

                        <dt class="col-5">Tanggal selesai</dt>
                        <dd class="col-7">{{ $rental->tanggal_selesai->format('d M Y') }}</dd>

                        <dt class="col-5">Total hari</dt>
                        <dd class="col-7">{{ $rental->total_hari }} hari</dd>

                        <dt class="col-5">Harga per hari</dt>
                        <dd class="col-7">Rp {{ number_format($rental->car->harga_per_hari, 0, ',', '.') }}</dd>

                        <dt class="col-5">Total harga</dt>
                        <dd class="col-7 fw-semibold">Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</dd>

                        <dt class="col-5">Catatan</dt>
                        <dd class="col-7">{{ $rental->catatan ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted mb-3">Pembayaran</h2>

                    @if ($rental->payment)
                        @php($warnaBayar = \App\Models\Payment::WARNA[$rental->payment->status] ?? 'secondary')
                        <p class="small mb-1">
                            Status: <span class="badge text-bg-{{ $warnaBayar }}">{{ $rental->payment->status }}</span>
                        </p>
                        <p class="small text-muted mb-2">
                            Rp {{ number_format($rental->payment->jumlah, 0, ',', '.') }}
                            via {{ $rental->payment->metode }}
                            @if ($rental->payment->tanggal_bayar)
                                &middot; {{ $rental->payment->tanggal_bayar->format('d M Y') }}
                            @endif
                        </p>

                        @if ($rental->payment->bukti_transfer)
                            <a href="{{ Storage::url($rental->payment->bukti_transfer) }}" target="_blank" rel="noopener">
                                <img src="{{ Storage::url($rental->payment->bukti_transfer) }}" alt="Bukti transfer"
                                     class="rounded mb-2" width="120" height="90" style="object-fit: cover">
                            </a>
                        @endif
                    @else
                        <p class="small text-muted mb-2">Belum ada pembayaran untuk rental ini.</p>
                    @endif

                    @if (! in_array($rental->status, ['dibatalkan', 'selesai'], true) && $rental->payment?->status !== 'diverifikasi')
                        <a href="{{ route('user.payments.create', $rental) }}" class="btn btn-primary btn-sm">
                            {{ $rental->payment ? 'Perbarui pembayaran' : 'Bayar sekarang' }}
                        </a>
                    @endif

                    <hr>

                    <h2 class="h6 text-uppercase text-muted mb-2">Aksi</h2>

                    @if ($rental->status === 'menunggu')
                        <form method="POST" action="{{ route('user.rentals.batalkan', $rental) }}"
                              onsubmit="return confirm('Batalkan booking ini?')">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan booking</button>
                        </form>
                        <p class="text-muted small mt-2 mb-0">
                            Hanya booking berstatus menunggu yang bisa dibatalkan sendiri.
                        </p>
                    @else
                        <p class="text-muted small mb-0">
                            Booking berstatus {{ $rental->status }} tidak bisa dibatalkan dari halaman ini.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
