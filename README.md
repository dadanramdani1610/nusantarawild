# NusantaraWild — Laravel (Blade + Tailwind CSS + Vanilla JS) + MySQL

Versi baru website NusantaraWild: Blade untuk tampilan, Tailwind CSS v4 untuk gaya,
JavaScript murni (`public/js/app.js`, tanpa library) untuk interaksi, dan MySQL.

Isi ZIP ini adalah **lapisan aplikasi** yang ditempel di atas proyek Laravel baru
(folder `vendor/` Laravel tidak ikut karena besar).

## Langkah pasang (XAMPP / Laragon)

Syarat: PHP 8.2+, Composer, MySQL/MariaDB.

1. Buat proyek Laravel baru:
   `composer create-project laravel/laravel nusantarawild`
2. Salin **semua isi ZIP ini** ke folder `nusantarawild` (timpa file yang sama:
   `routes/web.php`, `package.json`, `app/Models/User.php`, dll).
3. Import database: buka phpMyAdmin → Import → pilih `database/db_nusantarawild.sql`
   (otomatis membuat database `db_nusantarawild`).
4. Salin `.env.example` menjadi `.env`, lalu: `php artisan key:generate`
   (cek `DB_USERNAME` / `DB_PASSWORD` sesuai MySQL Anda).
5. Jalankan: `php artisan serve` → buka http://localhost:8000

**Jangan** menjalankan `php artisan migrate` — tabel sudah dibuat oleh file SQL.
Session/cache memakai `file`, jadi tidak butuh tabel bawaan Laravel.

## Akun demo (segera ganti)
| Role  | Email                      | Password |
|-------|----------------------------|----------|
| Admin | admin@nusantarawild.test   | admin123 |
| User  | budi@example.com           | user123  |

## Mengubah tampilan (opsional)
CSS sudah ter-build di `public/css/app.css`. Jika mengubah class Tailwind:
`npm install` lalu `npm run build:css` (atau `npm run watch:css`).

## Struktur database
`users` · `destinasi` · `booking` (FK ke users & destinasi) · `kontak` · `staf`.
Total booking dihitung di server (harga × jumlah orang), kode booking unik `NWxxxxxx`.

## Peta fitur
- Publik: beranda, daftar destinasi (cari, filter kategori, riwayat pencarian), detail,
  booking (total real-time), struk, riwayat booking, e-tiket cetak, tentang, staf, kontak, login/daftar.
- Admin (`/admin`): dashboard, CRUD destinasi (upload foto), booking (filter + export CSV),
  user, staf, pesan masuk.

## Catatan data
Destinasi id 10–13, 17, 18 mengikuti website lama; id 1–6 adalah contoh tambahan.
Ciater belum punya foto (memakai placeholder) — upload dari admin.

hallo p info
