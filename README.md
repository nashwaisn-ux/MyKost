# MyKost

Aplikasi web manajemen kos-kosan berbasis **Laravel 13**. Pemilik kos mengelola kamar, penghuni, tagihan bulanan, dan keluhan. Penghuni melihat tagihan, mengunggah bukti transfer, dan mengirim keluhan.

> Personal project mata kuliah Pengembangan Sistem Informasi Berbasis Web Lanjut.

## Fitur Utama

**Admin (pemilik kos)**
- Dashboard: kamar terisi/kosong, tagihan belum lunas, keluhan baru, pendapatan bulan ini
- CRUD kamar dengan upload foto
- Check-in / check-out penghuni (status kamar berubah otomatis)
- Buat tagihan, verifikasi (terima/tolak) bukti pembayaran
- Kelola keluhan (status diubah lewat Ajax) dan pengumuman
- Pencarian berdasarkan nama penghuni (sewa, tagihan, keluhan)

**Penghuni**
- Dashboard: info kamar, tagihan belum dibayar, pengumuman
- Upload bukti transfer dan lihat riwayat pembayaran
- Kirim keluhan dengan foto dan lihat tanggapan admin
- Mendaftar sendiri lewat halaman login (akun baru selalu berperan `penghuni`)

**Fitur tambahan: Laravel Scheduler**
- Command `tagihan:generate` membuat tagihan bulanan otomatis tiap tanggal 1
- Aman dijalankan berulang (tidak membuat tagihan dobel), mendukung `--dry-run` dan `--periode`
- Dilengkapi feature test

## Teknologi

- Laravel 13, PHP 8.3, MySQL
- Laravel Breeze (Blade) untuk autentikasi
- Tailwind CSS 3 (plugin `@tailwindcss/forms`), Alpine.js, Vite
- Eloquent ORM, Form Request, Policy, Middleware
- Laravel Scheduler dan Artisan Command
- PHPUnit (feature test)
- Mailpit untuk uji email di lokal

## Konsep Laravel yang Diterapkan

| Konsep | Penerapan |
|---|---|
| Routing & Controller | Resource controller, route group per role |
| Migration & Eloquent | 7 tabel dengan relasi hasMany/belongsTo, eager loading |
| Blade | Layout, komponen (`status-badge`, `stat-card`), partial form |
| Validasi | Form Request untuk setiap form |
| Autentikasi | Breeze, redirect berdasarkan role |
| Authorization | Middleware `role`, Policy (`TagihanPolicy`, `KeluhanPolicy`) |
| File Storage | Disk `public` (foto kamar, keluhan) dan disk `private` (bukti transfer, diakses lewat Policy) |
| Ajax | Ubah status keluhan memakai Fetch API (PATCH + JSON + CSRF) |
| Database Transaction | Check-in/out dan verifikasi pembayaran |
| Email | Reset password, diuji lewat Mailpit |

## Instalasi

Prasyarat: PHP 8.3+, Composer, Node.js, MySQL.

```bash
git clone https://github.com/nashwaisn-ux/MyKost.git
cd MyKost

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Buat database `mykost` di MySQL, lalu atur `.env`:

```env
DB_CONNECTION=mysql
DB_DATABASE=mykost
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Saat mengembangkan, jalankan `npm run dev` sebagai pengganti `npm run build`.

## Akun Demo

Semua akun berasal dari seeder, dengan password `password`.

| Role | Email | Keterangan |
|---|---|---|
| Admin | admin@kos.test | Pemilik kos |
| Penghuni | budi@kos.test | Sewa aktif |
| Penghuni | siti@kos.test | Sewa aktif, ada pembayaran menunggu verifikasi |
| Penghuni | andi@kos.test | Sewa aktif |
| Penghuni | dewi@kos.test | Tanpa sewa (untuk mencoba check-in) |

Penghuni baru bisa mendaftar sendiri lewat tombol **Daftar** di halaman login. Akun baru selalu berperan `penghuni` dan baru melihat data setelah admin membuat sewanya.

## Uji Email Lokal dengan Mailpit

Secara bawaan `.env.example` memakai `MAIL_MAILER=log`, jadi email hanya ditulis ke `storage/logs/laravel.log`. Untuk melihat email di kotak masuk:

1. Pasang dan jalankan Mailpit: <https://mailpit.axllent.org/docs/install/>
2. Ubah di `.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=127.0.0.1
   MAIL_PORT=1025
   ```
   lalu jalankan `php artisan config:clear`.
3. Buka <http://localhost:8025>, kemudian coba **Forgot your password?** di halaman login. Email reset masuk ke Mailpit.

## Menjalankan Scheduler

```bash
php artisan tagihan:generate --dry-run              # simulasi
php artisan tagihan:generate                        # buat tagihan bulan ini
php artisan tagihan:generate --periode=2026-12      # periode tertentu
php artisan schedule:work                           # jalankan scheduler di lokal
```

Terjadwal tiap tanggal 1 pukul 00:05 (`routes/console.php`). 
Di server, tambahkan cron: `* * * * * cd /path/proyek && php artisan schedule:run >> /dev/null 2>&1`

## Testing

```bash
php artisan test
```

## Screenshot

![Dashboard Admin](docs/dashboard-admin.png)
![Data Kamar](docs/kamar.png)
![Verifikasi Pembayaran](docs/verifikasi.png)
![Dashboard Penghuni](docs/dashboard-penghuni.png)

## Struktur Database

`users` → `sewas` ← `kamars` · `sewas` → `tagihans` → `pembayarans` · `users` → `keluhans` · `pengumumans`

## Referensi

- Laravel: <https://laravel.com/docs> (Routing, Eloquent, Authorization/Policies, Form Requests, File Storage, Task Scheduling, Vite)
- Laravel Breeze (kerangka autentikasi dan komponen Blade): <https://laravel.com/docs/starter-kits>
- Tailwind CSS: <https://tailwindcss.com/docs>, plugin `@tailwindcss/forms`
- Alpine.js: <https://alpinejs.dev>
- Ikon: Heroicons (MIT) <https://heroicons.com>
- Font Plus Jakarta Sans via Bunny Fonts: <https://fonts.bunny.net>
- Mailpit: <https://mailpit.axllent.org>
- Materi selama perkuliahan
- Claude AI dipakai sebagai alat bantu pengembangan; seluruh kode sudah dipahami dan dapat dijelaskan.

## Pembuat

Nashwa Isnainiah Sonsana - 2403126077