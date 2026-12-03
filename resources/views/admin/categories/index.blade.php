@extends('layouts.app')

@section('title', 'Kategori Mobil')

@section('content')
    @include('admin.partials.menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Kategori Mobil</h1>
            <p class="text-muted small mb-0">Total {{ $kategori->total() }} kategori.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">+ Tambah kategori</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">#</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th class="text-center" style="width: 130px">Jumlah mobil</th>
                        <th class="text-end" style="width: 220px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td class="text-muted">{{ $kategori->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td class="text-muted small">{{ $item->deskripsi ?: '—' }}</td>
                            <td class="text-center">
                                <span class="badge badge-soft">{{ $item->cars_count }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.show', $item) }}" class="btn btn-outline-secondary btn-sm">Lihat</a>
                                <a href="{{ route('admin.categories.edit', $item) }}" class="btn btn-warning btn-sm">Ubah</a>
                                <form action="{{ route('admin.categories.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $kategori->links() }}</div>
@endsection
