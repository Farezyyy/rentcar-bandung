{{-- $user dikirim dari ProfileController@edit (auth()->user()) --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-1">Informasi profil</h2>
        <p class="text-muted small mb-4">Nama dan email dipakai untuk masuk ke aplikasi.</p>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success small py-2" role="alert">Profil berhasil disimpan.</div>
        @endif

        {{-- Model User bawaan Breeze belum mewajibkan verifikasi email,
             jadi blok ini praktis tidak tampil. --}}
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="alert alert-warning small">
                Email kamu belum diverifikasi. Kami sudah mengirim tautan verifikasi
                saat pendaftaran &mdash; cek kotak masuk.
            </div>
        @endif

        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input id="name" name="name" type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name) }}"
                       required autofocus autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $user->email) }}"
                       required autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input id="no_hp" name="no_hp" type="text" maxlength="20"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp', $user->no_hp) }}"
                       placeholder="08xxxxxxxxxx" autocomplete="tel">
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Dipakai admin untuk menghubungi kamu soal mobil.</div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" maxlength="255"
                          class="form-control @error('alamat') is-invalid @enderror"
                          placeholder="Alamat di Bandung">{{ old('alamat', $user->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            {{-- Form terpisah di luar form utama: HTML tidak boleh punya <form> di dalam <form> --}}
            <form method="post" action="{{ route('verification.send') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-warning">
                    Kirim ulang email verifikasi
                </button>
            </form>
        @endif
    </div>
</div>
