@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    @include('admin.partials.menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard Admin</h1>
            <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}.</p>
        </div>
        <span class="badge text-bg-warning fs-6">Admin</span>
    </div>

    @if ($pembayaranMenunggu > 0)
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2" role="alert">
            <span>Ada <strong>{{ $pembayaranMenunggu }}</strong> pembayaran menunggu verifikasi.</span>
            <a href="{{ route('admin.payments.index', ['status' => 'menunggu']) }}" class="btn btn-sm btn-dark">
                Periksa sekarang
            </a>
        </div>
    @endif

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Total mobil</p>
                    <p class="display-6 mb-0">{{ $totalMobil }}</p>
                    <a href="{{ route('admin.cars.index') }}" class="small text-decoration-none">Kelola mobil</a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Mobil tersedia</p>
                    <p class="display-6 mb-0 text-success">{{ $mobilTersedia }}</p>
                    <a href="{{ route('admin.cars.index') }}" class="small text-decoration-none">Lihat daftar</a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Rental aktif</p>
                    <p class="display-6 mb-0 text-primary">{{ $rentalAktif }}</p>
                    <a href="{{ route('admin.rentals.index') }}" class="small text-decoration-none">Kelola rental</a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Pendapatan terverifikasi</p>
                    <p class="h4 mb-0">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
                    <span class="small text-muted">hanya pembayaran berstatus diverifikasi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 text-uppercase text-muted mb-0">5 rental terbaru</h2>
                <a href="{{ route('admin.rentals.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>

            @if ($rentalTerbaru->isEmpty())
                <p class="text-muted small mb-0">Belum ada rental.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Penyewa</th>
                                <th>Mobil</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-end"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rentalTerbaru as $item)
                                @php($warna = \App\Models\Rental::WARNA[$item->status] ?? 'secondary')
                                <tr>
                                    <td class="text-muted">{{ $item->id }}</td>
                                    <td class="small">{{ $item->user->name }}</td>
                                    <td class="small">{{ $item->car->merek }} {{ $item->car->nama }}</td>
                                    <td class="small text-nowrap">
                                        {{ $item->tanggal_mulai->format('d M') }} &ndash;
                                        {{ $item->tanggal_selesai->format('d M Y') }}
                                    </td>
                                    <td class="text-end small text-nowrap">
                                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge text-bg-{{ $warna }}">{{ $item->status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.rentals.show', $item) }}" class="small text-decoration-none">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
