@extends('layouts.app')

@section('title', 'Ubah Mobil')

@section('content')
    @include('admin.partials.menu')

    <div class="mb-3 small">
        <a href="{{ route('admin.cars.index') }}" class="text-decoration-none">&larr; Kembali ke daftar mobil</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h1 class="h5 mb-3">Ubah mobil: {{ $mobil->merek }} {{ $mobil->nama }}</h1>

            <form action="{{ route('admin.cars.update', $mobil) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.cars._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
