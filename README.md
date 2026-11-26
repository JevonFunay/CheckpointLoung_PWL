# Reservasi Ruangan Rental PlayStation

Aplikasi tugas kelompok PWL untuk memesan ruangan fisik dan bermain di tempat. Proyek memakai Laravel 12, Blade, Eloquent, Breeze untuk alur autentikasi, serta Tailwind dan Vite seperti di praktikum.

## Menjalankan di Mac

Buka folder proyek di VS Code dan jalankan perintah berikut di terminal terintegrasi. Gunakan PHP 8.4 atau lebih baru dengan `pdo_sqlite`, Composer 2, dan Node.js 22.12 atau lebih baru. Jika memakai Herd Lite dan perintah `php` belum ditemukan, jalankan `export PATH="$HOME/.config/herd-lite/bin:$PATH"` di terminal yang akan menjalankan PHP.

Untuk penyiapan pertama:

```sh
composer install
test -f .env || cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm ci
```

Jalankan `php artisan serve --host=127.0.0.1 --port=8000` di terminal pertama dan `npm run dev` di terminal kedua. Buka [aplikasi lokal](http://127.0.0.1:8000). Untuk memakai CSS hasil build, jalankan `npm run build` sekali dan jalankan server Laravel saja.

SQLite memakai `database/database.sqlite` secara bawaan. Seeder membuat tujuh tipe, delapan ruangan fisik, serta dua akun demo di lingkungan lokal dan pengujian. Pada penggunaan berikutnya, `php artisan migrate --seed` dapat dijalankan kembali tanpa mereset tabel. Buat `APP_KEY` sekali pada penyiapan pertama.

## Akun demo lokal

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Pelanggan | `pelanggan@rental.test` | `DemoPS123!` |
| Admin | `admin@rental.test` | `DemoPS123!` |

## Aturan yang dipakai

- Katalog menampilkan slot mendatang untuk **Hari Ini**, **Besok**, dan **Lusa**. Jika masih sebelum pukul 03:00 WIB, tab **Jadwal Semalam** memuat sisa slot dari hari operasional sebelumnya. Setiap sel **Tersedia** membuka konfirmasi untuk ruangan dan jam yang dipilih.
- Jadwal memakai WIB (Asia/Jakarta). Satu hari operasional berlangsung dari pukul 07:00 sampai 03:00 keesokan harinya. Jam mulai tersedia setiap satu jam. Jika sebuah ruangan kosong di sela jam bulat setelah pesanan selesai, papan menambahkan pilihan mulai pada waktu tersebut.
- Durasi dimulai dari 1 jam dan dapat diubah per 30 menit di halaman konfirmasi. Jam selesai, total, dan ketersediaan diperiksa ulang setiap kali durasi berubah. Tombol konfirmasi dinonaktifkan jika durasi bentrok atau melewati jam tutup. Tarif dihitung sesuai jumlah menit dan dibulatkan ke rupiah terdekat.
- Pengunjung dan pelanggan melihat nama ruangan. Admin melihat nama diikuti kode ruangan fisik.
- Ketersediaan diperiksa per ruangan fisik. SQ-01 dan SQ-02 sama-sama bertipe Squad Room dan jadwal masing-masing berdiri sendiri.
- Konfirmasi ulang mengecek ketersediaan dan tarif dalam transaksi database. SQLite mengambil kunci tulis sejak awal melalui `BEGIN IMMEDIATE`. Jika tarif berubah sejak ringkasan ditampilkan, pelanggan melihat total terbaru sebelum mengonfirmasi kembali.
- Tarif dan total disimpan pada transaksi. Ruangan yang pernah dipesan mempertahankan kode dan tipe. Admin dapat menonaktifkan ruangan tersebut. Label nama tipe di riwayat mengikuti master.
- Pembatalan tersedia bagi pemilik reservasi sebelum jam mulai. Riwayat menyimpan status `dipesan` atau `dibatalkan`.

## Pemeriksaan yang dijalankan

- `composer test` lulus dengan 17 pengujian fitur dan 268 asersi. Pengujian memakai SQLite `:memory:` dan mencakup batas pemesanan sampai lusa, perubahan durasi, peringatan bentrok sebelum konfirmasi, jam operasional, otorisasi, pembatalan, dan pengelolaan master.
- Uji HTTP paralel memakai file SQLite sementara dan beberapa worker PHP. Dua sesi mengonfirmasi jadwal SQ-01 yang tumpang tindih. Satu reservasi Rp56.000 tersimpan dan satu permintaan kembali ke pencarian dengan pesan bentrok.
- `npm run build`, kompilasi Blade, dan pemeriksaan format PHP dengan Pint berhasil. Beranda dan katalog merespons HTTP 200. CSS dan ilustrasi juga berhasil dimuat lewat server Vite.
- Pemeriksaan visual di browser desktop dan HP belum selesai karena host pratinjau browser bawaan tidak tersedia.
