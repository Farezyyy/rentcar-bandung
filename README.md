# RentCar Bandung

Aplikasi web penyewaan mobil untuk studi kasus tugas (Pengganti UTS).
Pelanggan bisa melihat katalog, memesan dengan tanggal tertentu, mengunggah bukti
pembayaran, dan melihat riwayat sewanya. Admin mengelola kategori, mobil, rental,
dan memverifikasi pembayaran dari satu dashboard.

**Anggota kelompok**

| Nama | NIM |
|---|---|
| Fadhil Muhammad Farezy | 10124172 |
| Rivano Dwirafiandra Thufail | 10124459 |

---

## 1. Fitur

**Publik**
- Landing page + katalog mobil
- Filter kategori, transmisi, kapasitas minimal, rentang harga
- Pencarian merek/nama mobil, pagination
- Detail mobil (spesifikasi, harga, status)

**Pelanggan** (login)
- Booking dengan tanggal mulai & selesai
- Total hari dan total harga dihitung server, bentrok tanggal ditolak otomatis
- Daftar tanggal yang sudah dipakai tampil di form booking
- Unggah/ulang bukti pembayaran (transfer atau tunai)
- Riwayat sewa + detail booking, batalkan booking selama status `menunggu`
- Ubah profil (nama, email, no HP, alamat)

**Admin**
- Dashboard: jumlah mobil, mobil tersedia, rental aktif, pendapatan terverifikasi, pembayaran menunggu, 5 rental terbaru
- CRUD kategori (hapus ditolak bila masih dipakai mobil)
- CRUD mobil + upload foto + pencarian + pagination (hapus ditolak bila punya riwayat rental)
- Kelola rental: filter status, ubah status sesuai alur, edit tanggal, hapus
- Verifikasi/tolak pembayaran (verifikasi otomatis mengonfirmasi rental)

**Alur status rental**

```
menunggu -> dikonfirmasi -> berjalan -> selesai
        \-> dibatalkan          \-> dibatalkan
```
Status `selesai` dan `dibatalkan` bersifat final.

---

## 2. Teknologi

- Laravel 12 (PHP 8.3)
- Laravel Breeze (Blade) untuk autentikasi
- Bootstrap 5 lewat Vite + npm (tanpa CDN, aman untuk demo offline)
- MySQL + Eloquent, migration, seeder
- Git

---

## 3. Menjalankan di Laragon

Prasyarat: Laragon dengan PHP 8.2+ (dites di 8.3.33), MySQL, Composer, Node.js.

1. **Salin project** ke folder Laragon, misalnya `C:\laragon\www\rentcar-bandung`.

2. **Buat database kosong** bernama `rental_mobil`
   (HeidiSQL: klik kanan pada server -> Create new -> Database), atau lewat terminal:
   ```bash
   mysql -u root -e "CREATE DATABASE rental_mobil CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
   Tabel **tidak** dibuat manual; semuanya dibuat oleh migration.

3. **Pasang dependency** dari folder project:
   ```bash
   composer install
   npm install
   ```

4. **Siapkan `.env`**:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan bagian database:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rental_mobil
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Bawaannya user `root` tanpa password (setting standar Laragon).

5. **Migrasi + data contoh**:
   ```bash
   php artisan migrate --seed
   ```

6. **Tautkan folder storage** supaya foto mobil dan bukti transfer bisa diakses browser:
   ```bash
   php artisan storage:link
   ```

7. **Jalankan**:
   - Cara cepat: `php artisan serve --port=8131` lalu buka `http://127.0.0.1:8131`
   - Cara Laragon: pastikan folder project ada di `C:\laragon\www`, klik **Start All**,
     lalu buka `http://rentcar-bandung.test` (Laragon membuat virtual host otomatis).

8. **Aset tampilan**: jalankan `npm run dev` saat mengembangkan, atau `npm run build`
   untuk membuat file produksi di `public/build` (wajib ada, kalau tidak halaman
   error "Vite manifest not found").

---

## 4. Akun demo (dari seeder)

| Peran | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Pelanggan | budi@example.com | password |
| Pelanggan | siti@example.com | password |

> Password ini hanya untuk demo kuliah. Ganti bila aplikasi dipakai sungguhan.

Data contoh: 5 kategori, 13 mobil, 4 rental (status bervariasi), 3 pembayaran.

---

## 5. Halaman penting

| URL | Akses | Keterangan |
|---|---|---|
| `/` | publik | landing page + katalog + filter |
| `/mobil/{id}` | publik | detail mobil |
| `/login`, `/register` | publik | autentikasi (Breeze) |
| `/dashboard` | login | dialihkan sesuai role |
| `/user/mobil/{id}/booking` | pelanggan | form booking |
| `/user/rental` | pelanggan | riwayat sewa |
| `/user/rental/{id}/pembayaran` | pelanggan | form pembayaran |
| `/admin/dashboard` | admin | statistik |
| `/admin/categories`, `/admin/cars` | admin | CRUD data master |
| `/admin/rentals` | admin | kelola rental |
| `/admin/payments` | admin | verifikasi pembayaran |

---

## 6. Struktur kode yang perlu diketahui

```
app/
  Http/Controllers/
    Admin/            category, car, rental, payment (khusus admin)
    Auth/             bawaan Breeze
    HomeController.php       katalog + detail mobil
    RentalController.php     booking pelanggan
    PaymentController.php    pembayaran pelanggan
    DashboardController.php  dashboard per role
  Http/Middleware/RoleMiddleware.php   middleware 'role:admin'
  Http/Requests/ProfileUpdateRequest.php
  Models/             Category, Car, Rental, Payment, User
lang/id/              pesan validasi & auth Bahasa Indonesia
resources/views/
  layouts/            app (navbar/footer), guest
  partials/           navbar, footer, alerts
  home/               landing + detail mobil
  admin/              dashboard, categories, cars, rentals, payments
  user/               dashboard, rentals, payments
routes/web.php        hanya deklarasi route + middleware
database/seeders/     5 seeder (user, kategori, mobil, rental, payment)
```

Beberapa bagian yang sering ditanyakan saat presentasi:

- **Hitung hari sewa** (`RentalController@store`): `diffInDays + 1`, inklusif.
- **Cek bentrok** (`Rental::scopeBentrok`): `tanggal_mulai <= selesai AND tanggal_selesai >= mulai`.
- **Kunci baris mobil** saat booking: `DB::transaction` + `lockForUpdate()` mencegah dua booking bersamaan lolos.
- **Otorisasi data**: `abort_if($rental->user_id !== auth()->id(), 403)` di controller, bukan hanya menyembunyikan tombol.
- **Status rental**: `Rental::TRANSISI` + `statusBerikutnya()`, divalidasi di server.

---

## 7. Catatan keamanan

1. `.env` tidak ikut Git (lihat `.gitignore`); hanya `.env.example` yang di-commit.
2. Semua form POST/PUT/DELETE memakai `@csrf` dan `@method(...)`.
3. Setiap model memakai `$fillable`; tidak ada `Model::create($request->all())`.
4. Upload file divalidasi `mimes:jpg,jpeg,png|max:2048` (2048 KB = 2 MB) dan disimpan
   dengan nama acak lewat `store()`, hanya path yang masuk database.
5. Route admin dilindungi middleware `role:admin`; route pelanggan memakai `auth`.
6. Query memakai Eloquent/query builder dengan binding, bukan string SQL gabungan.
7. Untuk demo akhir, set `APP_DEBUG=false` di `.env` agar error SQL tidak tampil ke pengguna.
8. Token CSRF basi (tombol Masuk diklik dua kali, tombol Back, sesi habis) tidak berakhir di
   layar "419 Page Expired" buntu: `bootstrap/app.php` mengantar ke dashboard bila sudah login,
   atau kembali ke formulir dengan pesan ramah. Halaman HTML dikirim `Cache-Control: no-store`
   (`App\Http\Middleware\NoStoreResponse`) supaya formulir bertoken lama tidak dipulihkan cache.

---

## 8. Perintah yang sering dipakai

```bash
php artisan migrate:fresh --seed   # reset database + isi data contoh
php artisan storage:link           # kalau foto/bukti tidak muncul
php artisan route:list             # melihat semua route
php artisan optimize:clear         # membersihkan cache config/route/view
npm run build                      # build aset untuk produksi
```
