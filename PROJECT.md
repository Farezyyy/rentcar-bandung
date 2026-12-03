# PROJECT.md — RentCar Bandung

> Dokumen ini adalah "kontrak kerja" kelompok dan panduan wajib untuk AI mentor.
> Setiap tahap dikerjakan **satu per satu**, berhenti setelah selesai, dan menunggu konfirmasi "lanjut".
> Semua kode harus bisa dijelaskan sendiri oleh anggota kelompok ke dosen.

---

## 1. Ringkasan Project dan Tujuan

| Item | Isi |
|---|---|
| Nama aplikasi | **RentCar Bandung** |
| Jenis | Aplikasi web penyewaan mobil (studi kasus tugas Pengganti UTS) |
| Mata kuliah | ______________________ |
| Dosen | ______________________ |
| Anggota 1 | Fadhil Muhammad Farezy / NIM 10124172 |
| Anggota 2 | Rivano Dwirafiandra Thufail / NIM 10124459 |
| Deadline | 5 Desember 2026 |
| Lingkungan | Windows + **Laragon** (Apache/Nginx, MySQL, PHP, Composer, Node.js) |
| Folder project | `C:\laragon\www\rentcar-bandung` |
| Database | MySQL `rental_mobil` @ `127.0.0.1:3306`, user `root`, password kosong |
| URL lokal | `http://rentcar-bandung.test` (virtual host Laragon) atau `http://127.0.0.1:8131` (php artisan serve) |

### Stack yang dipakai
- **Laravel 12.x** (PHP 8.3.33 terpasang di Laragon; Laravel 13 juga kompatibel, tapi kita pakai 12 agar stabil dan cocok dengan materi kuliah).
- **Laravel Breeze (Blade)** untuk autentikasi login/register/logout.
- **Bootstrap 5** (via Vite/npm) untuk seluruh tampilan. *Tidak* memakai Tailwind, *tidak* memakai CDN.
- **MySQL** + Eloquent ORM, migration, seeder.
- **Git + GitHub**.

### Tujuan
1. Pelanggan bisa melihat katalog mobil, memesan dengan tanggal yang tidak bentrok, mengunggah bukti bayar, dan melihat riwayat sewanya sendiri.
2. Admin bisa mengelola kategori, mobil, rental, dan memverifikasi pembayaran lewat satu dashboard.

### Masalah yang diselesaikan
Pencatatan sewa manual di rental mobil rawan **bentrok jadwal** (satu mobil disewakan ke dua orang di tanggal yang sama) dan **sulit dilacak** (status sewa, status bayar, dan total pendapatan tersebar di buku/chat). Aplikasi ini menyimpan semuanya di satu database, menolak booking yang tanggalnya tumpang-tindih, dan menampilkan status serta pendapatan secara otomatis.

### Alur singkat pengguna
1. Pengunjung membuka landing page -> melihat katalog mobil dan filter.
2. Klik detail mobil -> klik "Sewa Sekarang".
3. Jika belum login, diarahkan ke halaman login/register. Setelah login, isi form booking (tanggal mulai, tanggal selesai).
4. Sistem menghitung total hari & total harga, lalu mengecek bentrok jadwal. Jika bentrok -> ditolak dengan pesan. Jika aman -> rental dibuat dengan status `menunggu`.
5. User mengunggah bukti transfer -> status pembayaran `menunggu`.
6. Admin mengonfirmasi rental (`dikonfirmasi` -> `berjalan`) dan memverifikasi pembayaran (`diverifikasi`).
7. Setelah mobil dikembalikan, admin menandai rental `selesai`. User bisa melihat riwayatnya.

---

## 2. Checklist Ketentuan Tugas

- [x] **1. Authentication** — login, register, logout (Breeze). Semua halaman privat hanya bisa dibuka setelah login.
- [x] **2. CRUD** — minimal **4 tabel** yang benar-benar terhubung database: `categories`, `cars`, `rentals`, `payments` (+ `users` lewat Breeze).
- [x] **3. Routing + Controller** — memakai **resource controller**; tidak ada logika di `routes/web.php` (hanya pemanggilan controller).
- [x] **4. Form validasi** — validasi di controller/store request; pesan error ditampilkan di Blade.
- [x] **5. Blade layout** — layout utama `layouts/app.blade.php` dengan `@extends`, `@section`, dan komponen `@include` (navbar, footer, alert).
- [x] **6. Keamanan dasar** — `@csrf` di semua form, `@method('PUT'/'DELETE')` untuk update/hapus, `$fillable` di setiap model, tidak ada kredensial di kode.
- [x] **7. Authorization role** — middleware buatan sendiri `role` (`admin` / `user`) + pengecekan kepemilikan data di controller (user hanya lihat/ubah rental miliknya).
- [x] **8. Kode rapi** — komentar singkat di bagian penting, relasi Eloquent dipakai (bukan query manual `JOIN` untuk semua join).
- [x] **9. GitHub** — repo berisi source code, `.env` **tidak** ikut, ada `.env.example` dan `README.md`.
- [ ] **10. Laporan** — maksimal 4 halaman A4, diunggah ke LMS: identitas, deskripsi, fitur, tabel & relasi, pembagian tugas, screenshot, link GitHub, kendala & solusi.

---

## 3. Struktur Database dan Relasi

Database: `rental_mobil` (dibuat **kosong** dulu; semua tabel dibuat lewat migration — tidak ada SQL manual).

### Tabel `users` (tambahan dari Breeze)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigIncrements | PK |
| name | string(100) | nama lengkap |
| email | string | unique |
| email_verified_at | timestamp | nullable |
| password | string | hash bcrypt |
| role | string(10) | `admin` / `user`, default `user` |
| no_hp | string(20) | nullable |
| alamat | text | nullable |
| remember_token | string | nullable |
| timestamps | | created_at, updated_at |

### Tabel `categories`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigIncrements | PK |
| nama | string(50) | unique (MPV, SUV, City Car, Sedan, Sport) |
| deskripsi | text | nullable |
| timestamps | | |

### Tabel `cars`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigIncrements | PK |
| category_id | foreignId | FK -> `categories.id` |
| merek | string(50) | Toyota, Honda, ... |
| nama | string(80) | Avanza, Brio, ... |
| plat_nomor | string(15) | **unique** |
| tahun | smallInteger | 4 digit realistis (1990..sekarang) |
| transmisi | string(10) | `manual` / `automatic` |
| kapasitas | unsignedTinyInteger | jumlah penumpang |
| harga_per_hari | unsignedInteger | rupiah, >= 0 |
| foto | string | nullable, path file |
| status | string(15) | `tersedia` / `disewa` / `perawatan`, default `tersedia` |
| timestamps | | |

### Tabel `rentals`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigIncrements | PK |
| user_id | foreignId | FK -> `users.id` |
| car_id | foreignId | FK -> `cars.id` |
| tanggal_mulai | date | |
| tanggal_selesai | date | >= tanggal_mulai |
| total_hari | unsignedSmallInteger | hasil hitung |
| total_harga | unsignedInteger | total_hari x harga_per_hari |
| status | string(15) | `menunggu` / `dikonfirmasi` / `berjalan` / `selesai` / `dibatalkan`, default `menunggu` |
| catatan | text | nullable |
| timestamps | | |

### Tabel `payments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigIncrements | PK |
| rental_id | foreignId | FK -> `rentals.id` |
| metode | string(10) | `transfer` / `tunai` |
| jumlah | unsignedInteger | nominal dibayar |
| bukti_transfer | string | nullable, path file |
| status | string(12) | `menunggu` / `diverifikasi` / `ditolak` |
| tanggal_bayar | date | nullable |
| timestamps | | |

### Relasi
| Relasi | Implementasi | Arti |
|---|---|---|
| Category hasMany Car | `$category->cars()` | satu kategori punya banyak mobil |
| Car belongsTo Category | `$car->category()` | satu mobil punya satu kategori |
| User hasMany Rental | `$user->rentals()` | satu user banyak booking |
| Car hasMany Rental | `$car->rentals()` | satu mobil banyak riwayat booking |
| Rental belongsTo User | `$rental->user()` | booking milik satu user |
| Rental belongsTo Car | `$rental->car()` | booking untuk satu mobil |
| Rental hasOne Payment | `$rental->payment()` | satu rental satu pembayaran |
| Payment belongsTo Rental | `$payment->rental()` | satu pembayaran milik satu rental |

> Catatan sengaja: **tidak** memakai tabel pivot banyak-ke-banyak. Relasinya sederhana supaya mudah dijelaskan dan sesuai kebutuhan bisnis.

### Aturan foreign key (diputuskan di PROJECT.md, bukan diubah belakangan)
- `rentals.user_id` -> `cascadeOnDelete`: user dihapus, rental ikut (toh user pelanggan, bukan akun admin yang aktif dipakai).
- `rentals.car_id` -> `restrictOnDelete`: mobil yang punya riwayat rental tidak boleh dihapus; admin harus menonaktifkannya (status `perawatan`) atau hapus rental dulu.
- `payments.rental_id` -> `cascadeOnDelete`: pembayaran tidak bermakna tanpa rental.

### Aturan status (state machine sederhana)
- Rental: `menunggu` -> `dikonfirmasi` -> `berjalan` -> `selesai`; bisa `dibatalkan` dari `menunggu` / `dikonfirmasi` (oleh admin) atau `menunggu` (oleh user pemilik).
- Mobil dianggap "terpakai" pada tanggal X jika ada rental berstatus `menunggu`, `dikonfirmasi`, atau `berjalan` yang mencakup tanggal tersebut.
- Payment: `menunggu` -> `diverifikasi` atau `ditolak`.

### Data seeder
- 1 admin: `admin@example.com` / `password` (role `admin`).
- 2 user: `budi@example.com` dan `siti@example.com` / `password` (role `user`).
- 5 kategori: MPV, SUV, City Car, Sedan, Sport.
- Minimal 10 mobil.
- Beberapa rental contoh (status bervariasi: menunggu, dikonfirmasi, selesai) + pembayaran contoh (menunggu, diverifikasi).

---

## 4. Daftar Fitur

### Admin
1. **Dashboard** — kartu statistik: total mobil, mobil tersedia, rental aktif (status `dikonfirmasi`/`berjalan`), total pendapatan dari pembayaran `diverifikasi`; tabel 5 rental terbaru.
2. **CRUD kategori** — tambah, lihat, ubah, hapus. Hapus kategori ditolak jika masih dipakai mobil.
3. **CRUD mobil** — termasuk **upload foto**, **pencarian** (merek/nama/plat), **pagination**; hapus mobil ditolak jika punya riwayat rental.
4. **Kelola rental** — lihat semua (filter status), ubah status (konfirmasi, berjalan, selesai, batalkan), edit, hapus.
5. **Kelola pembayaran** — lihat daftar, buka bukti transfer, verifikasi atau tolak.
6. **Daftar user** — lihat akun pelanggan yang terdaftar (read-only).

### User (pelanggan)
1. **Landing page + katalog** — filter kategori, transmisi, rentang harga, kapasitas; pencarian nama/merek.
2. **Detail mobil** — spesifikasi, harga, foto, status tersedia.
3. **Form booking** — pilih tanggal mulai & selesai; total hari dan total harga dihitung server-side.
4. **Cek ketersediaan** — booking ditolak jika tanggal bentrok dengan rental lain yang masih aktif pada mobil yang sama.
5. **Upload bukti pembayaran** — jpg/jpeg/png max 2 MB.
6. **Riwayat rental** — hanya miliknya sendiri; bisa batalkan selama status `menunggu`.
7. **Edit profil** — bawaan Breeze.

### Logika inti (wajib bisa dijelaskan)

**A. Hitung total hari dan total harga**
Dihitung **inklusif**: sewa 1 Agustus s/d 3 Agustus = 3 hari (tanggal ambil dan tanggal kembali sama-sama dihitung, karena mobil tidak bisa disewakan ke orang lain di hari itu).

```php
$totalHari  = $tanggalMulai->diffInDays($tanggalSelesai) + 1;
$totalHarga = $totalHari * $car->harga_per_hari;
```

Contoh: 1 Agustus -> 3 Agustus, harga Rp 350.000/hari => `2 + 1 = 3` hari => Rp 1.050.000.

**B. Cek bentrok tanggal (overlap)**
Dua rentang `[A, B]` dan `[C, D]` bentrok jika **A <= D DAN B >= C**. Ketemu cukup satu kondisi, maka bentrok.

```php
// Di model Rental — dipakai berulang, jadi dibuat scope
public function scopeBentrok($query, $carId, $mulai, $selesai, $abaikanId = null)
{
    return $query->where('car_id', $carId)
        ->whereIn('status', self::STATUS_AKTIF)     // menunggu, dikonfirmasi, berjalan
        ->where('tanggal_mulai', '<=', $selesai)     // A <= D
        ->where('tanggal_selesai', '>=', $mulai)     // B >= C
        ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId));
}
```

Contoh: rentang baru **10–12 Agustus**. Rental lama **11–15** (tumpang di tengah), **9–10** (berakhir di tanggal 10), **12–14** (mulai di tanggal 12) => ketiganya bentrok. Rental lama **5–8** atau **13–15** => aman.
Mengapa `9–10` bentrok? `9 <= 12` DAN `10 >= 10` => benar. Mobil baru dikembalikan tanggal 10 (sore), jadi tanggal 10 belum bisa dipakai penyewa berikutnya pada tanggal 10 (pagi). Karena hitungan kita inklusif, hari "selesai" tetap terpakai. -> ini penjelasan penting saat ditanya dosen.

**C. Kenapa tanggal dihitung inklusif / rentang tertutup**
Karena `total_hari` inklusif, penyewa lama "memakai" tanggal 10 juga. Jadi penyewa baru yang mulai tanggal 10 dianggap bentrok. Aturan ini konsisten: satu tanggal tidak boleh dipakai dua rental.

**D. Pengecekan kepemilikan (authorization data-level)**
Di controller rental/payment: `abort_if($rental->user_id !== auth()->id(), 403);` — jangan andalkan ID di URL. URL bisa diganti orang.

> Alternatif: Laravel Policy. Kita pakai `abort_if` + middleware agar mudah dijelaskan, lalu di LANGKAH 10 ditinjau apakah perlu Policy (kalau dosen menanyakan "authorization yang bawaan Laravel").

---

## 5. Aturan Validasi

| Form | Field | Aturan | Pesan (Bahasa Indonesia) |
|---|---|---|---|
| Register | name | required, max:100 | Nama wajib diisi |
| | email | required, email, unique:users | Email sudah terdaftar |
| | password | required, min:8, confirmed | Password minimal 8 karakter |
| Login | email/password | required | Email dan password wajib diisi |
| Profil | no_hp | nullable, max:20, regex angka/+/- | No HP tidak valid |
| | alamat | nullable, max:255 | Alamat maksimal 255 karakter |
| Kategori | nama | required, max:50, unique:categories,nama | Nama kategori sudah ada |
| | deskripsi | nullable, max:255 | |
| Mobil | category_id | required, exists:categories,id | Kategori tidak ditemukan |
| | merek, nama | required, string, max:50/80 | |
| | plat_nomor | required, max:15, unique:cars,plat_nomor | Plat nomor sudah terdaftar |
| | tahun | required, integer, digits:4, min:1990, max:{tahun sekarang} | Tahun tidak realistis |
| | transmisi | required, in:manual,automatic | |
| | kapasitas | required, integer, min:1, max:20 | |
| | harga_per_hari | required, integer, min:0 | Harga tidak boleh negatif |
| | foto | nullable, image, mimes:jpg,jpeg,png, max:2048 (KB = 2 MB) | Foto maks 2 MB, format jpg/jpeg/png |
| | status | required, in:tersedia,disewa,perawatan | |
| Booking | car_id | required, exists:cars,id | |
| | tanggal_mulai | required, date, after_or_equal:today | Tanggal mulai tidak boleh sebelum hari ini |
| | tanggal_selesai | required, date, after_or_equal:tanggal_mulai | Tanggal selesai harus >= tanggal mulai |
| | catatan | nullable, max:500 | |
| | (custom) | bentrok tanggal -> error `tanggal_mulai` | Mobil sudah disewa pada tanggal tersebut |
| Pembayaran | metode | required, in:transfer,tunai | |
| | jumlah | required, integer, min:1 | |
| | bukti_transfer | nullable/required-if transfer, file, mimes:jpg,jpeg,png, max:2048 | Bukti maks 2 MB (jpg/jpeg/png) |
| | tanggal_bayar | nullable, date, before_or_equal:today | |

**Dua jebakan validasi yang sering muncul**
- Saat **update**, aturan `unique` harus mengecualikan baris yang sedang diubah: `Rule::unique('cars','plat_nomor')->ignore($mobil->id)`. Tanpa ini, menyimpan data tanpa mengganti plat nomor akan ditolak.
- `max:2048` pada file dihitung dalam **kilobyte** (2048 KB = 2 MB), bukan dalam MB.

Aturan umum: validasi ditulis di controller (`$request->validate([...])`, bila panjang dipindah ke Form Request di LANGKAH 10), semua form punya `@csrf`, dan tampilan memakai `@error('field') <div class="text-danger">{{ $message }}</div> @enderror` + `old()` agar input tidak hilang saat gagal.

---

## 6. Tahap Pengerjaan (checklist)

- [x] **LANGKAH 0** — Buat `PROJECT.md` ini, lalu berhenti.
- [x] **LANGKAH 1** — Setup lingkungan: cek `php -v`, `composer create-project` Laravel 12 di `C:\laragon\www\rentcar-bandung`, buat database kosong `rental_mobil` (HeidiSQL & terminal), ubah `.env` ke MySQL, `php artisan migrate`, install Breeze Blade, integrasi Bootstrap 5 + Vite, layout utama `layouts/app.blade.php` (navbar/footer), akses via `rentcar-bandung.test` / `php artisan serve`.
- [x] **LANGKAH 2** — Migration (semua tabel), model + `$fillable` + `$casts` + relasi, seeder (admin, 2 user, 5 kategori, 10 mobil, rental & payment contoh).
- [x] **LANGKAH 3** — Middleware `role` (buatan sendiri, alias di `bootstrap/app.php`), route group admin/user, halaman 403, redirect setelah login sesuai role.
- [x] **LANGKAH 4** — CRUD kategori + CRUD mobil (admin): resource controller, upload foto, pencarian, pagination, validasi, proteksi hapus.
- [x] **LANGKAH 5** — Landing page + katalog + filter + pencarian + detail mobil (user, publik).
- [x] **LANGKAH 6** — Booking: form tanggal, hitung total hari & harga di server, cek bentrok via scope model, simpan rental `menunggu`, batalkan rental sendiri.
- [x] **LANGKAH 7** — Admin kelola rental (daftar + filter + ubah status + edit/hapus) dan halaman riwayat rental user (hanya milik sendiri).
- [x] **LANGKAH 8** — Pembayaran: upload bukti transfer, lihat bukti (admin), verifikasi/tolak, otomatis ubah status rental bila perlu.
- [x] **LANGKAH 9** — Dashboard admin: statistik + pendapatan + rental terbaru; ganti halaman `dashboard` bawaan Breeze.
- [x] **LANGKAH 10** — Finishing: rapikan validasi & pesan error, `README.md` (cara jalan di Laragon), checklist keamanan (`.env` tidak ter-commit, `@csrf`, `$fillable`, otorisasi), uji semua role, siapkan laporan 4 halaman & link GitHub. *(kode selesai; laporan 4 halaman + screenshot + push GitHub tetap tugas anggota)*

Aturan tiap tahap: berhenti setelah selesai, tunjukkan cara menguji, tunggu konfirmasi pengguna.

---

## 7. Pembagian Tugas

Isi nama anggota di bawah ini, lalu centang siapa mengerjakan apa. **Setiap baris boleh dibagi, tapi pemilik akhirnya harus jelas satu orang** agar bisa dipertanggungjawabkan saat ditanya dosen.

| No | Pekerjaan | Anggota 1 | Anggota 2 |
|---|---|---|---|
| 1 | Setup project, `.env`, database, Breeze, Bootstrap | | |
| 2 | Migration & seeder | | |
| 3 | Model + relasi + `$fillable`/`$casts` | | |
| 4 | Middleware role & routing | | |
| 5 | CRUD kategori | | |
| 6 | CRUD mobil + upload foto + pencarian + pagination | | |
| 7 | Landing page & katalog/filter | | |
| 8 | Detail mobil | | |
| 9 | Booking + hitung harga + cek bentrok | | |
| 10 | Kelola rental (admin) | | |
| 11 | Riwayat rental (user) | | |
| 12 | Pembayaran: upload bukti | | |
| 13 | Pembayaran: verifikasi admin | | |
| 14 | Dashboard admin | | |
| 15 | README, laporan, screenshot | | |
| 16 | Review kode silang (cek orang lain paham) | | |

**Pengingat Git:** kedua anggota wajib `commit` dan `push` dari akun GitHub masing-masing (`user.name` dan `user.email` di tiap laptop diset sesuai akun sendiri). Jangan commit memakai akun teman — riwayat kontribusi itu bukti kerja saat ditanya dosen.

---

## 8. Konvensi Kode

**Bahasa penamaan (diputuskan sekali, dipakai seterusnya):**
- Nama **tabel**: bahasa Inggris, plural, snake_case -> `users`, `categories`, `cars`, `rentals`, `payments`.
- Nama **kolom domain**: bahasa Indonesia, snake_case -> `nama`, `merek`, `plat_nomor`, `tahun`, `transmisi`, `kapasitas`, `harga_per_hari`, `tanggal_mulai`, `tanggal_selesai`, `total_hari`, `total_harga`, `status`, `catatan`, `metode`, `jumlah`, `bukti_transfer`, `tanggal_bayar`, `no_hp`, `alamat`.
- Pengecualian: kolom bawaan framework di `users` tetap Inggris (`name`, `email`, `password`, `remember_token`, `email_verified_at`) karena dipakai Breeze/Laravel auth. Jangan diduplikasi jadi `nama` + `name`.
- Model/Controller/Route: bahasa Inggris, mengikuti konvensi Laravel -> `Car`, `CarController`, `cars.index`, `Car::scopeBentrok`.
- Variabel di dalam controller/view: Indonesia bila mewakili domain -> `$mobil`, `$rental`, `$totalHari`.

**Aturan struktur:**
- Semua CRUD memakai **resource controller** (`Route::resource(...)`), hanya 7 method standar + method tambahan yang jelas namanya (`verifikasi`, `batalkan`, `katalog`).
- `routes/web.php` **hanya** berisi deklarasi route + middleware; tidak ada `if`, query DB, atau perhitungan di file route.
- Logika bisnis di **model** (scope, method, accessor) atau **controller**; view Blade hanya menampilkan.
- Perhitungan uang/jumlah hari tidak boleh di JavaScript saja — server tetap menghitung ulang sebelum simpan (JS hanya untuk tampilan).
- Setiap model punya `$fillable` (atau `$guarded = []` dengan alasan jelas — default kita `$fillable`).
- `$casts` untuk `date`, `integer`, dan hash password bila perlu.
- Semua form: `@csrf`; method PUT/PATCH/DELETE: `@method(...)`.
- Semua teks antarmuka bahasa Indonesia; nama variabel/fungsi mengikuti aturan di atas.
- Komentar kode singkat bahasa Indonesia hanya di bagian yang tidak jelas dari namanya (contoh: rumus overlap). Jangan mengomentari hal yang sudah jelas.
- Satu file = satu tanggung jawab. Jangan menaruh query rumit berulang di banyak controller; jadikan scope model.

**Bootstrap:**
- Bootstrap 5 diimpor lewat `resources/js/app.js` / `resources/css/app.css` + Vite (`npm install bootstrap @popperjs/core`). Tidak pakai CDN agar bisa jalan offline saat demo.
- Kelas Bootstrap dipakai langsung di Blade; tidak ada Tailwind. Komponen Breeze yang memakai Tailwind ditulis ulang.
- Warna aksen seragam (mis. `#0d6efd`), tombol aksi konsisten: primary = aksi utama, warning = ubah, danger = hapus/tolak.

---

## 9. Catatan Keamanan

1. `.env` **tidak** masuk GitHub — pastikan ada di `.gitignore`. Sediakan `.env.example` tanpa kredensial asli.
2. Jangan pernah commit `APP_KEY` asli, password DB, atau token apa pun. Kredensial hanya dari `.env`.
3. Semua form POST/PUT/DELETE wajib `@csrf`. Form ubah/hapus wajib `@method('PUT')` / `@method('DELETE')`.
4. Otorisasi dicek di **server**, bukan hanya menyembunyikan tombol di tampilan:
   - middleware `role:admin` untuk seluruh route admin;
   - middleware `auth` untuk route user;
   - pemilik data: `abort_if($rental->user_id !== auth()->id(), 403)` untuk show/edit/update/delete/batalkan dan untuk pembayaran.
5. Upload file: validasi `mimes:jpg,jpeg,png|max:2048`, simpan dengan nama acak (`store()`), bukan nama asli dari user; simpan di `storage/app/public`, akses lewat `storage:link`; simpan **path** di DB, bukan URL penuh.
6. Password selalu di-hash (Breeze sudah bcrypt). Jangan simpan/`log` password mentah.
7. Jangan menampilkan pesan error SQL mentah ke pengguna: set `APP_DEBUG=false` di `.env` produksi/demo akhir.
8. Gunakan `{{ }}` (escaped) di Blade untuk data dari user, bukan `{!! !!}`, kecuali memang HTML tepercaya.
9. Mass assignment hanya lewat `$fillable`; jangan `Model::create($request->all())` tanpa validasi.
10. Akun demo admin (`admin@example.com` / `password`) hanya untuk demo kuliah — tulis di README bahwa password wajib diganti bila dipakai sungguhan.

---

## 10. Aturan untuk AI

- Kerjakan per tahap dan BERHENTI sampai saya bilang lanjut
- Sebelum menulis kode, sebutkan file apa yang dibuat atau diubah
- Beri kode lengkap, lalu jelaskan fungsi tiap bagian secara singkat dan sederhana
- Beri cara menguji hasilnya (perintah artisan, URL yang dibuka, data yang dicoba)
- Beri saran pembagian tugas Anggota 1 vs Anggota 2 untuk tahap itu
- Jika memakai teknik atau library yang mungkin belum dipelajari di kuliah, jelaskan alasan dan cara kerjanya
- Jangan mengubah file atau struktur di luar tahap yang sedang dikerjakan
- Jangan berasumsi; jika ada yang kurang jelas, tanya dulu
- Ingatkan saya bahwa saya harus memahami dan mampu menjelaskan semua kode kepada dosen (aturan penggunaan AI di tugas ini)
- Di README.md, jelaskan cara menjalankan di Laragon, termasuk membuat database kosong dulu sebelum `php artisan migrate --seed`, `php artisan storage:link`, dan akun demo

---

## 11. Status Progress

| Tahap | Isi | Status | Dikerjakan oleh | Catatan |
|---|---|---|---|---|
| 0 | `PROJECT.md` | **selesai** | | dokumen ini |
| 1 | Setup lingkungan + Breeze + Bootstrap | **selesai** | | Laravel 12.74.0 + PHP 8.3.33 + MySQL `rental_mobil`; Breeze Blade; Bootstrap 5.3.9 lewat Vite; layout `layouts/app` + `layouts/guest` + partials; register/login/logout/profil/verifikasi email sudah diuji lewat HTTP |
| 2 | Migration, model, relasi, seeder | **selesai** | | 5 tabel baru + 3 kolom `users`; 4 model dengan relasi & `$fillable`/`$casts`; seeder 3 user (1 admin, 2 pelanggan), 5 kategori, 13 mobil, 4 rental, 3 pembayaran; diuji `migrate:fresh --seed`, relasi tinker, dan FK restrict/cascade |
| 3 | Middleware role & routing | **selesai** | | `RoleMiddleware` + alias `role`; route grup publik / auth / `user.` / `admin.`; `DashboardController` (redirect, admin, user); `errors/403.blade.php`; login redirect per role. Diuji lewat HTTP: tamu 302 ke login, pelanggan 403 di `/admin/dashboard`, admin 200, `/dashboard` dialihkan sesuai role |
| 4 | CRUD kategori & mobil | **selesai** | | `Admin\CategoryController` & `Admin\CarController` (resource 7 method), `admin.categories.*` + `admin.cars.*`; view index/create/edit/show + partial `_form`; upload foto ke `storage/app/public/mobil` (+`storage:link`), file lama dihapus saat ganti/hapus; pencarian `q` lewat `Car::scopeCari`, pagination 10/halaman Bootstrap 5 (`Paginator::useBootstrapFive()`); proteksi hapus kategori (masih dipakai mobil) & mobil (punya rental); `Car::STATUS` untuk daftar status. Diuji HTTP: tambah/ubah/hapus kategori & mobil, upload png, validasi (kosong, plat dobel, tahun 1850), unique saat update, 403 untuk pelanggan |
| 5 | Katalog, filter, detail mobil | **selesai** | | `HomeController@index` (hero + katalog) & `@show`; route `home` dan `cars.show` (`/mobil/{car}`); filter kategori/transmisi/kapasitas/rentang harga + pencarian `q` lewat `Car::scopeCari`, pagination 9 + `withQueryString`; view `home/index` & `home/show`; `welcome.blade.php` dihapus. Diuji HTTP: 13 mobil jadi 2 halaman (9+4), filter automatic=8, harga<=250rb=2, kapasitas>=7=6, MPV=4, q=avanza=1, filter ngawur tetap 200, detail 200 + `Sewa sekarang` nonaktif, mobil perawatan "Tidak tersedia", id tak ada 404, `/storage/mobil/*.png` 200 |
| 6 | Booking + hitung harga + cek bentrok | **selesai** | | `Rental::STATUS`/`STATUS_AKTIF` + `scopeBentrok` (A<=D dan B>=C); `RentalController` (create/store/show/batalkan) di grup `user.`; transaksi + `lockForUpdate()` pada baris mobil supaya cek bentrok aman dari race condition; `total_hari = diffInDays + 1`, `total_harga = hari x harga_per_hari`; form `user/rentals/create` (daftar tanggal terpakai + perkiraan biaya via JS untuk tampilan saja) & `user/rentals/show` (status, total, tombol batal); tombol "Sewa sekarang" di detail mobil aktif. Diuji HTTP: 10-12 Des = 3 hari Rp 1.050.000, 11-13 ditolak, 13-15 lolos, selesai<mulai & tanggal lampau ditolak, user lain 403, batal mengembalikan tanggal, status dikonfirmasi tidak bisa dibatalkan user |
| 7 | Kelola rental admin + riwayat user | **selesai** | | `Rental::TRANSISI` + `statusBerikutnya()` + `WARNA`; `Admin\RentalController` (index filter status + pencarian nama/plat, show, edit, update, `ubahStatus`, destroy) dengan `admin.rentals.*`; view `admin/rentals/{index,show,edit}`, tab Rental di menu admin; `RentalController@index` untuk riwayat user (`user/rental`) + view `user/rentals/index`; edit tanggal menghitung ulang total & mengecek bentrok dengan `abaikanId`; hapus rental ikut menghapus payment (cascade). Diuji HTTP: 4 rental, filter dikonfirmasi=1, cari siti=2, menunggu->dikonfirmasi, lompat dikonfirmasi->selesai ditolak, tanggal bentrok ditolak, 28-30 Des total 3x400rb=1.200.000, riwayat budi hanya id 1/3/5, hapus rental menghapus payment, pelanggan 403, detail rental orang 403 |
| 8 | Pembayaran + verifikasi | **selesai** | | `Payment::STATUS`/`WARNA`; `PaymentController` (create/store, updateOrCreate per `rental_id`, bukti wajib untuk transfer, unggah ulang setelah ditolak) route `user.payments.*`; `Admin\PaymentController` (index filter status, verifikasi, tolak) route `admin.payments.*`; verifikasi memakai `DB::transaction` dan otomatis menaikkan rental `menunggu` -> `dikonfirmasi`; tab Pembayaran di menu admin; kartu pembayaran di detail booking user + view `user/payments/create`. Diuji HTTP: 403 rental orang, tanpa bukti ditolak, file .txt ditolak, jumlah 0 ditolak, upload png jadi `menunggu`, admin tolak -> `ditolak`, unggah ulang -> `menunggu`, verifikasi -> payment `diverifikasi` + rental `dikonfirmasi`, ubah setelah diverifikasi ditolak, bukti `/storage/...` 200, pelanggan 403 |
| 9 | Dashboard admin | **selesai** | | `DashboardController@admin` menghitung total mobil, mobil tersedia, rental aktif (`dikonfirmasi`/`berjalan`), pendapatan dari `payments.diverifikasi`, jumlah pembayaran `menunggu`, dan 5 rental terbaru (`with('user','car')`); view `admin/dashboard` berisi 4 kartu statistik + alert pembayaran menunggu + tabel 5 rental terbaru; `@user` juga diberi statistik total booking, rental aktif, total pengeluaran. Diuji HTTP dengan membandingkan angka halaman vs query DB: 13 mobil, 10 tersedia, 2 aktif, pendapatan Rp 2.500.000, 1 pembayaran menunggu; dashboard budi 2 booking, 1 aktif, Rp 1.400.000 |
| 10 | Finishing, README, laporan | **kode selesai** | | `lang/id/{validation,auth,passwords,pagination}.php` + `APP_LOCALE=id`; profil menambah no_hp/alamat dengan `ProfileUpdateRequest` (max 100, regex no HP); pesan validasi register Indonesia; `README.md` (Laragon, akun demo, daftar URL, struktur, catatan keamanan); audit: 0 form POST tanpa `@csrf`, semua model `$fillable`, tidak ada `{!! !!}`, tidak ada `request->all()`, 4 `abort_if` kepemilikan, middleware `role:admin`; uji asap semua role (tamu/daftar/booking/bayar/verifikasi/berjalan/selesai + semua halaman admin & user 200); `git init` + commit awal 149 file, `.env` terabaikan. Sisa: laporan 4 halaman, screenshot, push GitHub |
