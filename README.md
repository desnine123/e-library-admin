# E-Library Admin Panel — PHP & MySQL

**Pemrograman Web 2 · Presensi 11 · Sistem Informasi Perpustakaan Digital**

## 🔑 AKSES DEMO UNTUK DOSEN

Silakan gunakan akun berikut untuk mengakses aplikasi E-Library Admin.

**LINK WEBSITE:**  
https://e-library-admin.freedev.app

| Keterangan | Akun Demo |
|---|---|
| Role | Admin |
| Email | Admin123@gmail.com |
| Password | Admin1234567 |

**Cara Login:**
1. Buka link website E-Library.
2. Masukkan email dan password di atas.
3. Klik tombol **Login**.
4. Dashboard Admin akan terbuka.

Akun ini disediakan untuk keperluan demonstrasi dan penilaian tugas Pemrograman Web 2.

---



E-Library Admin Panel merupakan aplikasi administrasi perpustakaan digital yang dikembangkan menggunakan **PHP Native, PDO, dan MySQL/MariaDB**. Aplikasi ini membantu pengelolaan data buku, kategori, anggota, peminjaman, dan pengembalian dalam satu sistem terpusat.

Versi ini melanjutkan proyek HTML/CSS/JavaScript sebelumnya. Tampilan Material Design 3, Chart.js, desain, dan dokumentasi awal dipertahankan. Data utama tidak lagi menggunakan `localStorage`; akun admin dan data operasional disimpan di database.

## Mulai dari sini

- Ikuti bagian **Clone dan Menjalankan Aplikasi** di bawah untuk mengambil proyek dari GitHub dan menjalankannya di komputer baru.
- Baca [INSTALL.md](INSTALL.md) untuk panduan instalasi lokal yang lebih lengkap.
- Baca [DEPLOYMENT.md](DEPLOYMENT.md) untuk persiapan hosting PHP–MySQL/MariaDB.
- Ikuti [DEMO.md](DEMO.md) untuk urutan demonstrasi aplikasi.
- Lihat [docs/AUDIT_DATABASE.md](docs/AUDIT_DATABASE.md) untuk catatan perubahan dan hasil pengujian database.

**Jangan jalankan dengan Live Server.** Aplikasi membutuhkan PHP dan database aktif. Tidak ada akun/password admin bawaan. Admin pertama dibuat melalui installer ber-token yang hanya dapat digunakan sebelum ada akun admin.

## Clone dan Menjalankan Aplikasi

Petunjuk berikut ditujukan untuk instalasi baru di komputer yang belum memiliki proyek dan database E-Library. Jika database lokal sudah tersedia dan berisi data, **jangan mengimpor ulang** `schema.sql` atau `demo.sql` ke database tersebut.

### 1. Persyaratan

- Git.
- XAMPP atau lingkungan PHP lokal.
- PHP **8.1+** dengan ekstensi `PDO`, `pdo_mysql`, session, dan JSON.
- MySQL 8+ atau MariaDB 10.4+ dengan InnoDB dan `utf8mb4`.
- Browser modern.

Proyek tidak membutuhkan Composer, npm, atau proses build.

### 2. Clone repository

Buka Command Prompt atau terminal, lalu jalankan:

```bash
git clone https://github.com/desnine123/e-library-admin.git
cd e-library-admin
```

Pastikan terminal berada di folder utama proyek, yaitu folder yang berisi `app`, `config`, `database`, `public`, `INSTALL.md`, dan `README.md`.

### 3. Jalankan layanan lokal

Jika menggunakan XAMPP:

1. Buka XAMPP Control Panel.
2. Nyalakan **Apache** agar phpMyAdmin dapat diakses.
3. Nyalakan **MySQL** (MariaDB).
4. Buka `http://localhost/phpmyadmin`.

Folder proyek tidak harus diletakkan di dalam `htdocs` karena aplikasi dijalankan menggunakan PHP built-in server pada langkah berikutnya. Simpan folder proyek di lokasi yang mudah diakses, misalnya `C:\proyek\e-library-admin`.

### 4. Buat database untuk instalasi baru

Di phpMyAdmin:

1. Buat database dengan nama `elibrary`.
2. Gunakan collation `utf8mb4_unicode_ci`.
3. Pilih database `elibrary`, buka menu **Import**, lalu impor file `database/schema.sql`.

File `schema.sql` membuat tabel yang digunakan aplikasi, yaitu `app_meta`, `admins`, `categories`, `books`, `members`, `loans`, dan `auth_attempts`.

### 5. Isi konfigurasi database

Proyek ini **tidak menggunakan file `.env`**. Konfigurasi disimpan di `config/config.php`.

1. Salin `config/config.example.php` menjadi `config/config.php`.
2. Buka `config/config.php` dan sesuaikan host, port, nama database, username, dan password database.
3. Untuk XAMPP lokal standar, konfigurasi biasanya menggunakan host `127.0.0.1`, port `3306`, database `elibrary`, user `root`, dan password kosong. Sesuaikan jika konfigurasi XAMPP milikmu berbeda.
4. Jangan mengunggah `config.php` yang berisi kredensial ke GitHub. File ini harus berada di luar document root `public/` dan sudah dikecualikan oleh `.gitignore`.

Contoh pengaturan lokal pada `config.php`:

```php
return [
    'db_host' => '127.0.0.1',
    'db_port' => 3306,
    'db_name' => 'elibrary',
    'db_user' => 'root',
    'db_password' => '',
    'db_socket' => '',
    'timezone' => 'Asia/Jakarta',
    'cookie_secure' => false,
    'setup_token' => '',
];
```

Contoh di atas hanya untuk lingkungan XAMPP lokal. Jangan menggunakan user `root` dengan password kosong pada hosting.

### 6. Data contoh (opsional)

Jika ingin menggunakan data demonstrasi pada database yang **baru dibuat**, impor `database/demo.sql` satu kali setelah `schema.sql`.

Seed demonstrasi berisi 9 judul buku, 106 eksemplar, 5 anggota, dan 5 transaksi. File ini tidak membuat akun admin.

Jika ingin memulai dengan data kosong, lewati langkah ini. **Jangan menjalankan ulang `demo.sql` pada database yang sudah berisi data**, karena dapat gagal akibat ID atau unique key yang sudah digunakan. Tidak perlu mengimpor ulang database lokal yang sudah berjalan.

### 7. Buat token installer dan akun admin pertama

Buat token acak melalui terminal.

Pada Windows dengan XAMPP:

```powershell
C:\xampp\php\php.exe -r "echo bin2hex(random_bytes(24)), PHP_EOL;"
```

Salin hasil token ke nilai `setup_token` pada `config/config.php`. Gunakan token yang sama ketika membuka halaman setup. Jangan membagikan token tersebut.

### 8. Jalankan aplikasi

Dari folder utama proyek, jalankan PHP built-in server:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public public/router.php
```

Jika PHP sudah terdaftar pada PATH, perintahnya dapat menggunakan:

```bash
php -S 127.0.0.1:8000 -t public public/router.php
```

Biarkan terminal tetap terbuka selama aplikasi digunakan. Buka alamat berikut di browser:

```text
http://127.0.0.1:8000/setup.php
```

Masukkan token, nama admin, email, dan password unik minimal 12 karakter untuk membuat akun admin pertama.

### 9. Selesaikan instalasi dan login

Setelah akun admin berhasil dibuat:

1. Kosongkan nilai `setup_token` pada `config/config.php`.
2. Hapus `public/setup.php` dari instalasi aktif.
3. Buka `http://127.0.0.1:8000/login.php`.
4. Login menggunakan akun admin yang baru dibuat.

Installer akan menolak pembuatan akun baru setelah admin pertama tersedia. PHP built-in server hanya untuk pengembangan/demo lokal, bukan server produksi.

> **Catatan database:** Langkah pembuatan database, impor schema, dan impor data contoh hanya untuk instalasi baru. Untuk komputer yang sudah memiliki database E-Library berisi data, gunakan database yang ada dan pastikan konfigurasi koneksinya sesuai. Jangan mengimpor ulang SQL tanpa kebutuhan dan backup.

## Fitur

- Login/logout admin menggunakan session server, password hash, pembatasan percobaan login, CSRF token, dan fitur ubah password.
- Dashboard dengan statistik database, grafik 7/30 hari, dan ringkasan harian.
- CRUD buku, kategori, dan anggota; pencarian, filter status/kategori, pengurutan judul, dan pagination.
- Form tambah/edit dengan validasi di browser dan server.
- Peminjaman dan pengembalian atomik; stok tersedia dihitung dari total eksemplar dikurangi pinjaman aktif.
- Penolakan peminjaman ganda untuk anggota/judul yang sama serta proteksi data berelasi.
- Detail, laporan buku dan peminjaman, rentang tanggal pinjam, ekspor CSV, serta cetak/PDF.
- Profil admin tersimpan di database. Perubahan password mengakhiri sesi lain.
- Cadangan JSON data operasional tanpa hash password; cadangan SQL lengkap melalui phpMyAdmin.
- Tata letak responsif, menu mobile, Chart.js, dan font lokal.

## Teknologi

| Teknologi | Kegunaan |
|---|---|
| PHP Native | Backend aplikasi |
| PDO | Koneksi dan akses database |
| MySQL/MariaDB | Penyimpanan data |
| HTML, CSS, JavaScript | Struktur, tampilan, dan interaksi |
| Chart.js | Visualisasi grafik |
| Material Design 3 | Sistem desain antarmuka |
| XAMPP | Lingkungan pengembangan lokal |
| Git dan GitHub | Pengelolaan source code |

## Struktur Folder

```text
E-Library-Admin-PHP/
├── app/                 bootstrap, autentikasi, repository, validasi SQL
├── config/              config.example.php; buat config.php sendiri
├── database/            schema.sql dan demo.sql opsional
├── public/               SATU-SATUNYA document root website
│   ├── index.php          dashboard
│   ├── login.php          login admin
│   ├── setup.php          pembuatan admin pertama
│   ├── router.php         router PHP built-in server
│   ├── pages/             master, transaksi, laporan, profil, form
│   ├── api/index.php      API snapshot dan mutasi
│   ├── css/ dan js/       tampilan dan interaksi aplikasi
│   └── vendor/ dan assets/ library lokal, lisensi, gambar desain
├── assets/                salinan gambar untuk dokumentasi perancangan
├── tests/                 pengujian integrasi/database/browser
├── tools/                 alat pendukung, termasuk reset admin via CLI
├── docs/                  audit database dan arsip tahap sebelumnya
├── PERANCANGAN.md         dokumentasi perancangan awal
├── INSTALL.md             instalasi lokal lebih lengkap
├── DEPLOYMENT.md          panduan hosting
├── DEMO.md                urutan demonstrasi
└── README.md
```

`config.php` berisi rahasia dan tidak disertakan dalam repository. Hanya folder `public/` yang boleh disajikan oleh web server. Folder `app`, `config`, `database`, `docs`, `tests`, dan `tools` harus ditempatkan di luar document root. Proyek tidak memakai Composer/npm untuk runtime.

## Perubahan dari Versi Sebelumnya

Data dari browser berbeda sekarang membaca database yang sama setelah halaman dimuat ulang/dinavigasikan. Tidak ada sinkronisasi realtime/push. Bila ada perubahan sejak halaman dibuka, penyimpanan versi lama ditolak dan pengguna diminta memuat ulang. Transaksi database dan kunci revisi mencegah dua operasi aplikasi memakai stok yang sama secara bersamaan.

Tidak ada migrasi otomatis data `localStorage` lama. `demo.sql` menyediakan seed contoh; data yang pernah diinput pengguna di versi browser lama tidak diambil atau dihapus. Tidak ada fallback `localStorage` saat server mati; aplikasi menampilkan error yang dapat ditindaklanjuti.

Tanggal bisnis memakai **Asia/Jakarta** dan tanggal server; browser menerima `serverDate`. API mengirim snapshot dataset untuk kebutuhan tugas berskala kecil, bukan optimasi ribuan/jutaan transaksi. Profil berlaku untuk akun yang sedang login. Satu akun admin dibuat melalui installer; belum ada menu pengelolaan banyak admin, role anggota, notifikasi email, atau denda.

## Dokumentasi Tambahan

- [INSTALL.md](INSTALL.md) — panduan instalasi lokal.
- [DEPLOYMENT.md](DEPLOYMENT.md) — panduan deployment ke hosting PHP–MySQL/MariaDB.
- [DEMO.md](DEMO.md) — urutan demonstrasi aplikasi.
- [PERANCANGAN.md](PERANCANGAN.md) — dokumentasi perancangan.
- [docs/AUDIT_DATABASE.md](docs/AUDIT_DATABASE.md) — audit database dan hasil pengujian.
- [docs/PERANCANGAN_DATABASE.md](docs/PERANCANGAN_DATABASE.md) — dokumentasi perancangan database.

## Pengumpulan

- **GitHub Repository:** https://github.com/desnine123/e-library-admin
- **Link Hosting:** https://e-library-admin.freedev.app
- **Link Figma:** https://www.figma.com/design/hdXNDcBzO6hDmFV3FsbxOe/Untitled?node-id=0-1

Repository GitHub berisi source code dan dokumentasi proyek. Link hosting digunakan untuk membuka serta mencoba aplikasi secara langsung setelah deployment selesai. Berikan kredensial demo admin kepada dosen secara terpisah; jangan mencantumkan password di repository publik.

## Catatan Keamanan

- Jangan mengunggah `config/config.php`, token setup, password, atau dump database yang berisi data pribadi ke repository publik.
- Gunakan akun database khusus aplikasi pada hosting; jangan gunakan akun `root`.
- Hosting harus menggunakan HTTPS dan `cookie_secure` harus diatur `true` pada `config.php`.
- Setelah membuat admin pertama, kosongkan `setup_token` dan hapus `public/setup.php` dari instalasi aktif.
- Hanya folder `public/` yang boleh menjadi document root web server.

---

**E-Library Admin Panel**  
Sistem Informasi Perpustakaan Digital · Pemrograman Web 2 · Presensi 11
