@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    @include('admin.partials.menu')

    <div class="mb-3 small">
        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">&larr; Kembali ke daftar kategori</a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 mb-3">Tambah kategori</h1>

                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf {{-- token CSRF: tanpa ini Laravel menolak POST dengan 419 --}}
                        @include('admin.categories._form')

                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
