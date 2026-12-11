# Reservasi Ruangan Rental PlayStation

Aplikasi tugas kelompok PWL untuk memesan ruangan fisik dan bermain di tempat. Proyek memakai Laravel 12, Blade, Eloquent, Breeze untuk alur autentikasi, serta Tailwind dan Vite seperti di praktikum.

## Menjalankan Secara Lokal (XAMPP / MySQL)

Buka folder proyek di VS Code dan jalankan perintah berikut di terminal terintegrasi. Gunakan PHP 8.4 atau lebih baru dengan `pdo_mysql` (dan `pdo_sqlite` untuk pengujian), Composer 2, Node.js 22.12 atau lebih baru, serta MySQL (misalnya lewat XAMPP).

Sebelum migrasi, nyalakan **MySQL** di XAMPP lalu buat database baru bernama `rental-ps` di phpMyAdmin (`http://localhost/phpmyadmin`).

Untuk penyiapan pertama:

```sh
composer install
test -f .env || cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm ci
```

Jalankan `php artisan serve --host=127.0.0.1 --port=8000` di terminal pertama dan `npm run dev` di terminal kedua. Buka [aplikasi lokal](http://127.0.0.1:8000). Untuk memakai CSS hasil build, jalankan `npm run build` sekali dan jalankan server Laravel saja.

Secara bawaan `.env.example` memakai MySQL (`DB_DATABASE=rental-ps`, `DB_USERNAME=root`, `DB_PASSWORD=` kosong). Sesuaikan `.env` jika username, password, atau port MySQL berbeda. Seeder membuat tujuh tipe, delapan ruangan fisik, serta dua akun demo di lingkungan lokal dan pengujian. Pada penggunaan berikutnya, `php artisan migrate --seed` dapat dijalankan kembali tanpa mereset tabel. Buat `APP_KEY` sekali pada penyiapan pertama.

## Akun demo lokal

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Pelanggan | `pelanggan@rental.test` | `DemoPS123!` |
| Admin | `admin@rental.test` | `DemoPS123!` |

## Aturan yang dipakai

- Katalog menampilkan slot mendatang untuk **Hari Ini**, **Besok**, dan **Lusa**. Jika masih sebelum pukul 03:00 WIB, tab **Jadwal Semalam** memuat sisa slot dari hari operasional sebelumnya. Setiap sel **Tersedia** membuka konfirmasi untuk ruangan dan jam yang dipilih.
- Jadwal memakai WIB (Asia/Jakarta). Satu hari operasional berlangsung dari pukul 07:00 sampai 03:00 keesokan harinya, dengan slot satu jam yang selalu dimulai pada menit 00. Reservasi lama tetap diperhitungkan berdasarkan waktu mulai dan selesai yang tersimpan.
- Durasi dimulai dari 1 jam dan dapat diubah per 1 jam di halaman konfirmasi. Jam selesai, total, dan ketersediaan diperiksa ulang setiap kali durasi berubah. Tombol konfirmasi dinonaktifkan jika durasi bentrok atau melewati jam tutup.
- Pengunjung dan pelanggan melihat nama ruangan. Admin melihat nama diikuti kode ruangan fisik.
- Ketersediaan diperiksa per ruangan fisik. SQ-01 dan SQ-02 sama-sama bertipe Squad Room dan jadwal masing-masing berdiri sendiri.
- Konfirmasi ulang mengecek ketersediaan dan tarif dalam transaksi database. SQLite mengambil kunci tulis sejak awal melalui `BEGIN IMMEDIATE`. Jika tarif berubah sejak ringkasan ditampilkan, pelanggan melihat total terbaru sebelum mengonfirmasi kembali.
- Tarif dan total disimpan pada transaksi. Ruangan yang pernah dipesan mempertahankan kode dan tipe. Admin dapat menonaktifkan ruangan tersebut. Label nama tipe di riwayat mengikuti master.
- Pembatalan tersedia bagi pemilik reservasi sebelum jam mulai. Riwayat menyimpan status `dipesan` atau `dibatalkan`.

## Pemeriksaan yang dijalankan

- `composer test` lulus dengan 17 pengujian fitur dan 267 asersi. Pengujian memakai SQLite `:memory:` dan mencakup slot jam bulat, bentrok dengan reservasi lama, batas pemesanan sampai lusa, peringatan bentrok sebelum konfirmasi, jam operasional, otorisasi, pembatalan, dan pengelolaan master.
- Uji HTTP paralel memakai file SQLite sementara dan beberapa worker PHP. Dua sesi mengonfirmasi jadwal SQ-01 yang tumpang tindih. Satu reservasi Rp56.000 tersimpan dan satu permintaan kembali ke pencarian dengan pesan bentrok.
- `npm run build`, kompilasi Blade, dan pemeriksaan format PHP dengan Pint berhasil. Beranda dan katalog merespons HTTP 200. CSS dan ilustrasi juga berhasil dimuat lewat server Vite.
- Pemeriksaan visual di browser desktop dan HP belum selesai karena host pratinjau browser bawaan tidak tersedia.
