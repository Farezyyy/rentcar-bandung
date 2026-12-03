{{-- Form kategori dipakai bersama oleh create.blade.php dan edit.blade.php. --}}
@php($kategori = $kategori ?? null)

<div class="mb-3">
    <label for="nama" class="form-label">Nama kategori <span class="text-danger">*</span></label>
    <input type="text" id="nama" name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $kategori->nama ?? '') }}" maxlength="50" required>
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Contoh: MPV, SUV, City Car, Sedan, Sport.</div>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="255"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
