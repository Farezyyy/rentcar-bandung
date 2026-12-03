@extends('layouts.app')

@section('title', 'Booking '.$mobil->merek.' '.$mobil->nama)

@section('content')
    <div class="mb-3 small">
        <a href="{{ route('cars.show', $mobil) }}" class="text-decoration-none">&larr; Kembali ke detail mobil</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card">
                @if ($mobil->foto)
                    <img src="{{ Storage::url($mobil->foto) }}" alt="{{ $mobil->nama }}" class="card-img-top car-photo">
                @endif
                <div class="card-body">
                    <h1 class="h5 mb-1">{{ $mobil->merek }} {{ $mobil->nama }}</h1>
                    <p class="text-muted small mb-3">{{ $mobil->category->nama }} &middot; {{ $mobil->tahun }}</p>

                    <p class="mb-1">
                        <span class="fw-semibold">Rp {{ number_format($mobil->harga_per_hari, 0, ',', '.') }}</span>
                        <span class="text-muted small">/hari</span>
                    </p>
                    <p class="text-muted small">
                        <span class="text-capitalize">{{ $mobil->transmisi }}</span> &middot;
                        {{ $mobil->kapasitas }} penumpang &middot; {{ $mobil->plat_nomor }}
                    </p>

                    <hr>

                    <h2 class="h6 text-uppercase text-muted">Tanggal yang sudah dipakai</h2>
                    @if ($jadwalTerpakai->isEmpty())
                        <p class="text-muted small mb-0">Belum ada booking aktif untuk mobil ini.</p>
                    @else
                        <ul class="list-unstyled small mb-0">
                            @foreach ($jadwalTerpakai as $jadwal)
                                <li>
                                    {{ $jadwal->tanggal_mulai->format('d M Y') }}
                                    &ndash; {{ $jadwal->tanggal_selesai->format('d M Y') }}
                                </li>
                            @endforeach
                        </ul>
                        <p class="text-muted small mb-0 mt-2">
                            Tanggal di atas masih dihitung terpakai, termasuk hari pengembalian.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 mb-3">Form booking</h2>

                    <form method="POST" action="{{ route('user.rentals.store', $mobil) }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="tanggal_mulai" class="form-label">Tanggal mulai <span class="text-danger">*</span></label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('tanggal_mulai') }}"
                                       class="form-control @error('tanggal_mulai') is-invalid @enderror">
                                @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="tanggal_selesai" class="form-label">Tanggal selesai <span class="text-danger">*</span></label>
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai" required
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('tanggal_selesai') }}"
                                       class="form-control @error('tanggal_selesai') is-invalid @enderror">
                                @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="catatan" class="form-label">Catatan untuk admin</label>
                                <textarea id="catatan" name="catatan" rows="3" maxlength="500"
                                          class="form-control @error('catatan') is-invalid @enderror"
                                          placeholder="Contoh: ambil di stasiun Bandung jam 09.00">{{ old('catatan') }}</textarea>
                                @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Kotak perkiraan: diisi JavaScript, server tetap menghitung ulang --}}
                        <div class="alert alert-light border small mt-3 mb-0" id="ringkasan">
                            Pilih tanggal mulai dan selesai untuk melihat perkiraan biaya.
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Buat booking</button>
                            <a href="{{ route('cars.show', $mobil) }}" class="btn btn-outline-secondary">Batal</a>
                        </div>

                        <p class="text-muted small mt-3 mb-0">
                            Booking tersimpan dengan status <strong>menunggu</strong>. Admin akan mengonfirmasi
                            setelah pembayaran diverifikasi.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Hanya untuk tampilan. Angka final dihitung PHP di RentalController::store().
        (function () {
            const hargaPerHari = {{ (int) $mobil->harga_per_hari }};
            const elMulai = document.getElementById('tanggal_mulai');
            const elSelesai = document.getElementById('tanggal_selesai');
            const kotak = document.getElementById('ringkasan');

            const rupiah = (angka) => 'Rp ' + angka.toLocaleString('id-ID');

            function hitung() {
                if (!elMulai.value || !elSelesai.value) {
                    kotak.textContent = 'Pilih tanggal mulai dan selesai untuk melihat perkiraan biaya.';
                    return;
                }

                const mulai = new Date(elMulai.value);
                const selesai = new Date(elSelesai.value);

                if (selesai < mulai) {
                    kotak.textContent = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
                    return;
                }

                const hari = Math.round((selesai - mulai) / 86400000) + 1;
                kotak.innerHTML = 'Perkiraan: <strong>' + hari + ' hari</strong> &times; '
                    + rupiah(hargaPerHari) + ' = <strong>' + rupiah(hari * hargaPerHari)
                    + '</strong> (server menghitung ulang saat disimpan)';
            }

            elMulai.addEventListener('change', hitung);
            elSelesai.addEventListener('change', hitung);
            hitung();
        })();
    </script>
@endpush
