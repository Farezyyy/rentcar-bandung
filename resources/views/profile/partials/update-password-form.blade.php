<div class="card">
    <div class="card-body p-4">
        <h2 class="h5 mb-1">Ubah password</h2>
        <p class="text-muted small mb-4">Pakai password yang panjang dan tidak dipakai di situs lain.</p>

        @if (session('status') === 'password-updated')
            <div class="alert alert-success small py-2" role="alert">Password berhasil diperbarui.</div>
        @endif

        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div class="mb-3">
                <label for="current_password" class="form-label">Password saat ini</label>
                <input id="current_password" name="current_password" type="password"
                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                       autocomplete="current-password">
                @error('current_password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="new_password" class="form-label">Password baru</label>
                <input id="new_password" name="password" type="password"
                       class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                       autocomplete="new-password">
                @error('password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="new_password_confirmation" class="form-label">Ulangi password baru</label>
                <input id="new_password_confirmation" name="password_confirmation" type="password"
                       class="form-control" autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary">Perbarui password</button>
        </form>
    </div>
</div>
