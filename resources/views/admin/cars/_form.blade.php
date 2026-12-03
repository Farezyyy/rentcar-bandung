{{-- Form mobil dipakai bersama oleh create.blade.php dan edit.blade.php --}}
@php($mobil = $mobil ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
        <select id="category_id" name="category_id"
                class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">— pilih kategori —</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}" @selected(old('category_id', $mobil->category_id ?? '') == $item->id)>
                    {{ $item->nama }}
                </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select id="status" name="status"
                class="form-select @error('status') is-invalid @enderror" required>
            @foreach (\App\Models\Car::STATUS as $status)
                <option value="{{ $status }}" @selected(old('status', $mobil->status ?? 'tersedia') === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="merek" class="form-label">Merek <span class="text-danger">*</span></label>
        <input type="text" id="merek" name="merek" maxlength="50" required
               class="form-control @error('merek') is-invalid @enderror"
               value="{{ old('merek', $mobil->merek ?? '') }}">
        @error('merek')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="nama" class="form-label">Nama mobil <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" maxlength="80" required
               class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $mobil->nama ?? '') }}">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="plat_nomor" class="form-label">Plat nomor <span class="text-danger">*</span></label>
        <input type="text" id="plat_nomor" name="plat_nomor" maxlength="15" required
               class="form-control @error('plat_nomor') is-invalid @enderror"
               value="{{ old('plat_nomor', $mobil->plat_nomor ?? '') }}"
               placeholder="D 1234 AB">
        @error('plat_nomor')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
        <input type="number" id="tahun" name="tahun" min="1990" max="{{ now()->year }}" required
               class="form-control @error('tahun') is-invalid @enderror"
               value="{{ old('tahun', $mobil->tahun ?? now()->year) }}">
        @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="transmisi" class="form-label">Transmisi <span class="text-danger">*</span></label>
        <select id="transmisi" name="transmisi"
                class="form-select @error('transmisi') is-invalid @enderror" required>
            @foreach (['manual', 'automatic'] as $transmisi)
                <option value="{{ $transmisi }}" @selected(old('transmisi', $mobil->transmisi ?? 'manual') === $transmisi)>
                    {{ $transmisi }}
                </option>
            @endforeach
        </select>
        @error('transmisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="kapasitas" class="form-label">Kapasitas (orang) <span class="text-danger">*</span></label>
        <input type="number" id="kapasitas" name="kapasitas" min="1" max="20" required
               class="form-control @error('kapasitas') is-invalid @enderror"
               value="{{ old('kapasitas', $mobil->kapasitas ?? '') }}">
        @error('kapasitas')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="harga_per_hari" class="form-label">Harga per hari (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga_per_hari" name="harga_per_hari" min="0" step="1000" required
               class="form-control @error('harga_per_hari') is-invalid @enderror"
               value="{{ old('harga_per_hari', $mobil->harga_per_hari ?? '') }}">
        @error('harga_per_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Tulis angka saja, tanpa titik. Contoh: 350000.</div>
    </div>

    <div class="col-md-4">
        <label for="foto" class="form-label">Foto</label>
        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">jpg/jpeg/png, maksimal 2 MB.</div>

        @if (! empty($mobil?->foto))
            <div class="mt-2">
                <img src="{{ Storage::url($mobil->foto) }}" alt="Foto saat ini"
                     class="rounded" width="120" height="90" style="object-fit: cover">
                <div class="form-text">Biarkan kosong kalau tidak ingin mengganti foto.</div>
            </div>
        @endif
    </div>
</div>
