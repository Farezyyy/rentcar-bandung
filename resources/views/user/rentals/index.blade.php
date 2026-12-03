@extends('layouts.app')

@section('title', 'Riwayat Sewa')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Riwayat sewa saya</h1>
            <p class="text-muted small mb-0">Hanya booking milik akun {{ auth()->user()->email }} yang tampil di sini.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-primary btn-sm">Sewa mobil lagi</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">#</th>
                        <th>Mobil</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-end" style="width: 130px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rental as $item)
                        @php($warna = \App\Models\Rental::WARNA[$item->status] ?? 'secondary')
                        <tr>
                            <td class="text-muted">{{ $item->id }}</td>
                            <td class="small">
                                {{ $item->car->merek }} {{ $item->car->nama }}<br>
                                <span class="text-muted">{{ $item->car->plat_nomor }}</span>
                            </td>
                            <td class="small">
                                {{ $item->tanggal_mulai->format('d M Y') }} &ndash; {{ $item->tanggal_selesai->format('d M Y') }}<br>
                                <span class="text-muted">{{ $item->total_hari }} hari</span>
                            </td>
                            <td class="text-end small text-nowrap">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-{{ $warna }}">{{ $item->status }}</span>
                                @if ($item->payment)
                                    <div class="text-muted small">bayar: {{ $item->payment->status }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('user.rentals.show', $item) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Kamu belum pernah menyewa mobil.
                                <a href="{{ route('home') }}" class="text-decoration-none">Lihat katalog</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $rental->links() }}</div>
@endsection
