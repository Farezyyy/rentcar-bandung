@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    @include('admin.partials.menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Pembayaran</h1>
            <p class="text-muted small mb-0">Total {{ $payment->total() }} pembayaran.</p>
        </div>
    </div>

    <ul class="nav nav-pills gap-2 mb-3">
        <li class="nav-item">
            <a class="nav-link {{ $filterStatus === null ? 'active' : '' }}"
               href="{{ route('admin.payments.index') }}">Semua</a>
        </li>
        @foreach (\App\Models\Payment::STATUS as $status)
            <li class="nav-item">
                <a class="nav-link {{ $filterStatus === $status ? 'active' : '' }}"
                   href="{{ route('admin.payments.index', ['status' => $status]) }}">{{ $status }}</a>
            </li>
        @endforeach
    </ul>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">#</th>
                        <th>Rental / Penyewa</th>
                        <th>Mobil</th>
                        <th class="text-end">Jumlah</th>
                        <th>Tanggal bayar</th>
                        <th class="text-center">Bukti</th>
                        <th class="text-center">Status</th>
                        <th class="text-end" style="width: 210px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payment as $item)
                        @php($warna = \App\Models\Payment::WARNA[$item->status] ?? 'secondary')
                        <tr>
                            <td class="text-muted">{{ $item->id }}</td>
                            <td class="small">
                                <a href="{{ route('admin.rentals.show', $item->rental) }}" class="text-decoration-none">
                                    Rental #{{ $item->rental_id }}
                                </a><br>
                                <span class="text-muted">{{ $item->rental->user->name }}</span>
                            </td>
                            <td class="small">{{ $item->rental->car->merek }} {{ $item->rental->car->nama }}</td>
                            <td class="text-end small text-nowrap">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}<br>
                                <span class="text-muted">{{ $item->metode }}</span>
                            </td>
                            <td class="small text-nowrap">
                                {{ $item->tanggal_bayar ? $item->tanggal_bayar->format('d M Y') : '—' }}
                            </td>
                            <td class="text-center">
                                @if ($item->bukti_transfer)
                                    <a href="{{ Storage::url($item->bukti_transfer) }}" target="_blank" rel="noopener">
                                        <img src="{{ Storage::url($item->bukti_transfer) }}" alt="Bukti transfer"
                                             class="rounded" width="60" height="45" style="object-fit: cover">
                                    </a>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-{{ $warna }}">{{ $item->status }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($item->status === 'menunggu')
                                    <form action="{{ route('admin.payments.verifikasi', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Verifikasi</button>
                                    </form>
                                    <form action="{{ route('admin.payments.tolak', $item) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-muted small">selesai diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $payment->links() }}</div>
@endsection
