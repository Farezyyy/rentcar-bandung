@extends('layouts.app')

@section('title', 'Kelola Rental')

@section('content')
    @include('admin.partials.menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Kelola Rental</h1>
            <p class="text-muted small mb-0">Total {{ $rental->total() }} rental.</p>
        </div>
    </div>

    {{-- Filter status: link biasa supaya bisa di-bookmark --}}
    <ul class="nav nav-pills gap-2 mb-3">
        <li class="nav-item">
            <a class="nav-link {{ $filterStatus === null ? 'active' : '' }}"
               href="{{ route('admin.rentals.index', ['q' => $kata ?: null]) }}">Semua</a>
        </li>
        @foreach (\App\Models\Rental::STATUS as $status)
            <li class="nav-item">
                <a class="nav-link {{ $filterStatus === $status ? 'active' : '' }}"
                   href="{{ route('admin.rentals.index', ['status' => $status, 'q' => $kata ?: null]) }}">{{ $status }}</a>
            </li>
        @endforeach
    </ul>

    <form method="GET" action="{{ route('admin.rentals.index') }}" class="row g-2 align-items-center mb-3">
        @if ($filterStatus)
            <input type="hidden" name="status" value="{{ $filterStatus }}">
        @endif
        <div class="col-sm-6 col-lg-4">
            <input type="search" name="q" value="{{ $kata }}" class="form-control"
                   placeholder="Cari nama penyewa, merek, atau plat nomor">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if ($kata !== '' || $filterStatus)
                <a href="{{ route('admin.rentals.index') }}" class="btn btn-link btn-sm">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">#</th>
                        <th>Penyewa</th>
                        <th>Mobil</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-end" style="width: 210px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rental as $item)
                        @php($warna = \App\Models\Rental::WARNA[$item->status] ?? 'secondary')
                        <tr>
                            <td class="text-muted">{{ $item->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->user->name }}</div>
                                <div class="text-muted small">{{ $item->user->email }}</div>
                            </td>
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
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.rentals.show', $item) }}" class="btn btn-outline-secondary btn-sm">Lihat</a>
                                <a href="{{ route('admin.rentals.edit', $item) }}" class="btn btn-warning btn-sm">Ubah</a>
                                <form action="{{ route('admin.rentals.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus rental ini? Pembayarannya juga ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada rental dengan filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $rental->links() }}</div>
@endsection
