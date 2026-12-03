@extends('layouts.app')

@section('title', 'Pembayaran Rental #'.$rental->id)

@section('content')
    <div class="mb-3 small">
        <a href="{{ route('user.rentals.show', $rental) }}" class="text-decoration-none">&larr; Kembali ke detail booking</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 mb-3">Rental #{{ $rental->id }}</h1>

                    <dl class="row small mb-0">
                        <dt class="col-5">Mobil</dt>
                        <dd class="col-7">{{ $rental->car->merek }} {{ $rental->car->nama }}</dd>

                        <dt class="col-5">Tanggal</dt>
                        <dd class="col-7">
                            {{ $rental->tanggal_mulai->format('d M Y') }} &ndash;
                            {{ $rental->tanggal_selesai->format('d M Y') }}
                        </dd>

                        <dt class="col-5">Total hari</dt>
                        <dd class="col-7">{{ $rental->total_hari }} hari</dd>

                        <dt class="col-5">Total tagihan</dt>
                        <dd class="col-7 fw-semibold">Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</dd>

                        <dt class="col-5">Status rental</dt>
                        <dd class="col-7">{{ $rental->status }}</dd>
                    </dl>

                    <hr>

                    <p class="text-muted small mb-0">
                        Transfer ke <strong>BCA 1234567890</strong> a.n. RentCar Bandung,
                        lalu unggah bukti transfernya di form sebelah.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 mb-3">Form pembayaran</h2>

                    @if ($rental->payment?->status === 'ditolak')
                        <div class="alert alert-danger small">
                            Pembayaran sebelumnya ditolak admin. Silakan unggah bukti yang benar.
                        </div>
                    @endif

                    {{-- enctype wajib karena form mengirim file --}}
                    <form method="POST" action="{{ route('user.payments.store', $rental) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="metode" class="form-label">Metode <span class="text-danger">*</span></label>
                                <select id="metode" name="metode"
                                        class="form-select @error('metode') is-invalid @enderror" required>
                                    @foreach (['transfer' => 'Transfer bank', 'tunai' => 'Tunai (bayar di tempat)'] as $nilai => $label)
                                        <option value="{{ $nilai }}" @selected(old('metode', $rental->payment->metode ?? 'transfer') === $nilai)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('metode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="jumlah" class="form-label">Jumlah dibayar (Rp) <span class="text-danger">*</span></label>
                                <input type="number" id="jumlah" name="jumlah" min="1" step="1000" required
                                       value="{{ old('jumlah', $rental->payment->jumlah ?? $rental->total_harga) }}"
                                       class="form-control @error('jumlah') is-invalid @enderror">
                                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="tanggal_bayar" class="form-label">Tanggal bayar</label>
                                <input type="date" id="tanggal_bayar" name="tanggal_bayar"
                                       max="{{ now()->toDateString() }}"
                                       value="{{ old('tanggal_bayar', now()->toDateString()) }}"
                                       class="form-control @error('tanggal_bayar') is-invalid @enderror">
                                @error('tanggal_bayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="bukti_transfer" class="form-label">Bukti transfer</label>
                                <input type="file" id="bukti_transfer" name="bukti_transfer"
                                       accept="image/jpeg,image/png"
                                       class="form-control @error('bukti_transfer') is-invalid @enderror">
                                @error('bukti_transfer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">jpg/jpeg/png, maksimal 2 MB. Wajib untuk transfer.</div>

                                @if ($rental->payment?->bukti_transfer)
                                    <div class="mt-2">
                                        <img src="{{ Storage::url($rental->payment->bukti_transfer) }}" alt="Bukti tersimpan"
                                             class="rounded" width="120" height="90" style="object-fit: cover">
                                        <div class="form-text">Bukti lama. Unggah file baru untuk mengganti.</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Kirim pembayaran</button>
                            <a href="{{ route('user.rentals.show', $rental) }}" class="btn btn-outline-secondary">Batal</a>
                        </div>

                        <p class="text-muted small mt-3 mb-0">
                            Setelah dikirim, status pembayaran menjadi <strong>menunggu</strong> sampai admin
                            memverifikasi.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
