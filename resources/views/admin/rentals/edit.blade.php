@extends('layouts.app')

@section('title', 'Ubah Rental #'.$rental->id)

@section('content')
    @include('admin.partials.menu')

    <div class="mb-3 small">
        <a href="{{ route('admin.rentals.show', $rental) }}" class="text-decoration-none">&larr; Kembali ke detail rental</a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 mb-1">Ubah rental #{{ $rental->id }}</h1>
                    <p class="text-muted small mb-4">
                        {{ $rental->user->name }} &middot; {{ $rental->car->merek }} {{ $rental->car->nama }}
                        (Rp {{ number_format($rental->car->harga_per_hari, 0, ',', '.') }}/hari)
                    </p>

                    <form method="POST" action="{{ route('admin.rentals.update', $rental) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="tanggal_mulai" class="form-label">Tanggal mulai <span class="text-danger">*</span></label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required
                                       value="{{ old('tanggal_mulai', $rental->tanggal_mulai->toDateString()) }}"
                                       class="form-control @error('tanggal_mulai') is-invalid @enderror">
                                @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="tanggal_selesai" class="form-label">Tanggal selesai <span class="text-danger">*</span></label>
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai" required
                                       value="{{ old('tanggal_selesai', $rental->tanggal_selesai->toDateString()) }}"
                                       class="form-control @error('tanggal_selesai') is-invalid @enderror">
                                @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select id="status" name="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                    {{-- Hanya status sekarang dan status yang boleh dituju --}}
                                    @foreach (array_unique(array_merge([$rental->status], $rental->statusBerikutnya())) as $status)
                                        <option value="{{ $status }}" @selected(old('status', $rental->status) === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">
                                    Alur: menunggu &rarr; dikonfirmasi &rarr; berjalan &rarr; selesai
                                    (bisa dibatalkan dari menunggu/dikonfirmasi).
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea id="catatan" name="catatan" rows="3" maxlength="500"
                                          class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $rental->catatan) }}</textarea>
                                @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <p class="text-muted small mt-3">
                            Total hari dan total harga dihitung ulang otomatis dari tanggal yang baru.
                        </p>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('admin.rentals.show', $rental) }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
