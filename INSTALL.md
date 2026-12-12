# Instalasi Lokal (PHP–MySQL)

## Kebutuhan

- PHP **8.1+** dengan ekstensi `PDO`, `pdo_mysql`, session, dan JSON.
- MySQL 8+ atau MariaDB 10.4+ dengan InnoDB/utf8mb4. Pengujian aktual dilakukan di PHP 8.4.27 dan **MariaDB 11.8.9**; MySQL Oracle belum dijalankan di lingkungan pengujian ini.
- Browser modern. Tidak membutuhkan npm, Composer, atau build.

XAMPP menyediakan PHP, Apache, MariaDB dan phpMyAdmin. MariaDB pada XAMPP merupakan database SQL kompatibel dengan rancangan MySQL proyek ini; bukan penyimpanan browser.

## Pilihan A — XAMPP di Windows

1. Ekstrak folder `E-Library-Admin-PHP` ke lokasi **di luar htdocs**, misalnya `C:\proyek\E-Library-Admin-PHP`.
2. Buka XAMPP Control Panel; nyalakan **Apache** (untuk phpMyAdmin) dan **MySQL** (MariaDB).
3. Buka `http://localhost/phpmyadmin`. Buat database `elibrary` dengan collation `utf8mb4_unicode_ci`.
4. Pilih database `elibrary` → Import → impor `database/schema.sql`.
5. Untuk contoh awal, impor `database/demo.sql` **satu kali saja pada database baru**. Jika ingin mulai kosong, lewati langkah ini. File demo tidak membuat akun admin.
6. Salin `config/config.example.php` menjadi `config/config.php`. Isi database host, port, nama, user, dan password. XAMPP standar lokal biasanya user `root`, password kosong, host `127.0.0.1`, port `3306`; sesuaikan jika pernah diubah. Jangan gunakan root/password kosong pada hosting.
7. Buat token acak lewat terminal:

```powershell
C:\xampp\php\php.exe -r "echo bin2hex(random_bytes(24)), PHP_EOL;"
```

8. Salin hasilnya ke `setup_token` pada config.php (minimal 32 karakter acak). Jangan membagikan token ini.
9. Dari terminal folder proyek, jalankan server PHP:

```powershell
cd C:\proyek\E-Library-Admin-PHP
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public public/router.php
```

10. Buka `http://127.0.0.1:8000/setup.php`. Masukkan token tadi, nama admin, email, dan password unik minimal 12 karakter. Jangan menggunakan password contoh tutorial.
11. Setelah berhasil, kosongkan `setup_token` pada config.php dan hapus `public/setup.php` dari instalasi aktif. Installer juga otomatis menolak pembuatan akun baru setelah admin pertama ada.
12. Buka `http://127.0.0.1:8000/login.php`, login dengan akun yang dibuat. Pertahankan terminal server tetap terbuka selama demo.

Server `php -S` hanya untuk pengembangan/demo lokal. Hosting produksi menggunakan Apache/Nginx/PHP-FPM yang disediakan penyedia hosting.

## Pilihan B — PHP CLI dan MySQL/MariaDB tersedia

Buat database lalu impor schema melalui client SQL atau phpMyAdmin. Contoh (password diminta lewat prompt, bukan ditulis ke perintah):

```sh
mysql -u root -p -e "CREATE DATABASE elibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p elibrary < database/schema.sql
mysql -u root -p elibrary < database/demo.sql
```

Salin config.example.php menjadi config.php, sesuaikan konfigurasi, buat setup_token acak dengan `php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"`, kemudian:

```sh
php -S 127.0.0.1:8000 -t public public/router.php
```

Buka setup.php, buat akun, kosongkan token/hapus installer, lalu login. Di sistem yang memakai socket Unix, isi `db_socket` dengan lokasi socket dan sesuaikan user; bila kosong, PDO memakai host/port.

## Data awal

Seed demo: 9 judul, 106 eksemplar, 5 anggota, 5 transaksi (4 aktif termasuk 1 terlambat, dan 1 selesai). Tanggal dibentuk saat **impor demo.sql**, bukan setiap refresh. Tahun/penerbit/kontak/jumlah stok merupakan data demonstrasi, bukan katalog terverifikasi. Menjalankan ulang demo.sql pada data yang sudah terisi dapat gagal karena ID/unique key; tidak perlu diimpor lagi.

## Jika bermasalah

| Gejala | Periksa |
|---|---|
| Source PHP terlihat/diunduh | Server tidak menjalankan PHP; hentikan akses publik dan gunakan hosting PHP |
| “could not find driver” pada log | Aktifkan pdo_mysql pada php.ini yang dipakai server |
| Aplikasi belum siap / database belum dapat diakses | Kredensial config.php, MySQL aktif, port, database dan schema sudah diimpor |
| Token instalasi tidak sesuai | setup_token di config.php sama dengan input; bukan password database |
| Cookie/login berulang di lokal | cookie_secure=false untuk HTTP lokal; pastikan cookies diizinkan |
| Data berubah di sesi lain | Muat ulang, periksa perubahan terbaru, baru simpan ulang |
| Koneksi putus saat menyimpan | Muat ulang dan cek apakah operasi tersimpan sebelum mencoba kembali |
| Login dibatasi | Tunggu 15 menit setelah delapan percobaan salah dari IP yang sama |

Aplikasi tidak menampilkan detail kredensial/query di browser; detail kegagalan dicatat pada log PHP server. Pemulihan password oleh pemilik dapat dilakukan melalui `tools/reset-admin.php` (CLI saja; lihat bagian di file tersebut). Jangan membuka akses folder config/app/database ke web.
