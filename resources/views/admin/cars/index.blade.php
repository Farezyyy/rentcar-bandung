@extends('layouts.app')

@section('title', 'Daftar Mobil')

@section('content')
    @include('admin.partials.menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Daftar Mobil</h1>
            <p class="text-muted small mb-0">
                Total {{ $mobil->total() }} mobil
                @if ($kata !== '')
                    untuk pencarian &ldquo;{{ $kata }}&rdquo;
                @endif
            </p>
        </div>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary btn-sm">+ Tambah mobil</a>
    </div>

    <form method="GET" action="{{ route('admin.cars.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-sm-6 col-lg-4">
            <input type="search" name="q" value="{{ $kata }}" class="form-control"
                   placeholder="Cari merek, nama, atau plat nomor">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if ($kata !== '')
                <a href="{{ route('admin.cars.index') }}" class="btn btn-link btn-sm">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">#</th>
                        <th style="width: 80px">Foto</th>
                        <th>Mobil</th>
                        <th>Kategori</th>
                        <th>Plat / Tahun</th>
                        <th>Transmisi</th>
                        <th class="text-center">Kapasitas</th>
                        <th class="text-end">Harga/hari</th>
                        <th class="text-center">Status</th>
                        <th class="text-end" style="width: 200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mobil as $item)
                        @php
                            // Warna badge mengikuti status mobil.
                            $warna = ['tersedia' => 'success', 'disewa' => 'primary', 'perawatan' => 'secondary'][$item->status] ?? 'secondary';
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $mobil->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($item->foto)
                                    <img src="{{ Storage::url($item->foto) }}" alt="{{ $item->nama }}"
                                         class="rounded" width="60" height="45" style="object-fit: cover">
                                @else
                                    <span class="text-muted small">tanpa foto</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->merek }} {{ $item->nama }}</td>
                            <td class="small">{{ $item->category->nama }}</td>
                            <td class="small">
                                {{ $item->plat_nomor }}<br>
                                <span class="text-muted">{{ $item->tahun }}</span>
                            </td>
                            <td class="small text-capitalize">{{ $item->transmisi }}</td>
                            <td class="text-center small">{{ $item->kapasitas }} org</td>
                            <td class="text-end small text-nowrap">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-{{ $warna }}">{{ $item->status }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.cars.show', $item) }}" class="btn btn-outline-secondary btn-sm">Lihat</a>
                                <a href="{{ route('admin.cars.edit', $item) }}" class="btn btn-warning btn-sm">Ubah</a>
                                <form action="{{ route('admin.cars.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus mobil ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                Tidak ada mobil yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $mobil->links() }}</div>
@endsection
