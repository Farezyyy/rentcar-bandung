<div class="card">
    <div class="card-body p-4">
        <h2 class="h5 text-danger mb-1">Hapus akun</h2>
        <p class="text-muted small mb-3">
            Setelah akun dihapus, semua data sewa milikmu ikut terhapus dan tidak
            bisa dikembalikan. Masukkan password untuk memastikan ini memang kamu.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Hapus akun ini permanen? Tindakan tidak bisa dibatalkan.');">
            @csrf
            @method('delete')

            <div class="mb-3">
                <label for="password_delete" class="form-label">Password</label>
                <input id="password_delete" name="password" type="password"
                       class="form-control @error('password', 'deleteUser') is-invalid @enderror">
                @error('password', 'deleteUser')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-danger w-100">Hapus akun</button>
        </form>
    </div>
</div>
