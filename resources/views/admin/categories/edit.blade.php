@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
    @include('admin.partials.menu')

    <div class="mb-3 small">
        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">&larr; Kembali ke daftar kategori</a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 mb-3">Ubah kategori: {{ $kategori->nama }}</h1>

                    <form action="{{ route('admin.categories.update', $kategori) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- HTML form hanya mengenal GET/POST; @method memberi tahu Laravel ini PUT --}}
                        @include('admin.categories._form')

                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
