# Hosting dan Pengumpulan

Versi ini harus berjalan pada **hosting PHP–MySQL/MariaDB**, bukan GitHub Pages atau deployment statis Vercel. GitHub tetap digunakan untuk menyimpan source. Paket ini belum dipublikasikan ke akun hosting/GitHub mana pun dan belum memiliki URL produksi terverifikasi.

## Siapkan hosting

Pilih paket yang menyediakan PHP 8.1+, pdo_mysql, MySQL 8+/MariaDB 10.4+, phpMyAdmin, HTTPS, serta kemampuan mengatur document root atau menaruh berkas di luar public_html. Nama host database biasanya diberikan penyedia dan tidak selalu `localhost`.

### Opsi 1 — Document root dapat diatur

1. Unggah folder proyek lengkap, misalnya ke `/home/akun/elibrary`.
2. Atur document root domain/subdomain menjadi **`/home/akun/elibrary/public`**.
3. Folder `app`, `config`, `database`, `docs`, `tests` berada di luar document root. Jangan mengarahkan domain ke root repository.

### Opsi 2 — Document root tetap public_html

Gunakan susunan berikut, dengan folder privat berada **sejajar** dengan public_html:

```text
/home/akun/
  app/             isi app dari paket
  config/          isi config dari paket
  database/        SQL (boleh hapus dari server setelah impor)
  public_html/     ISI public dari paket, termasuk api/pages/css/js/vendor/assets
```

Kode memakai `dirname(__DIR__)` dan tetap menemukan app/config pada susunan ini. Jangan menaruh app/config di dalam public_html. Jangan menimpa folder dengan nama sama milik website lain; gunakan akun/subdomain dengan root tersendiri. Jika penyedia tidak mengizinkan file privat di luar root, pilih hosting yang mendukung struktur tersebut atau minta bantuan konfigurasi server sebelum publikasi.

## Database dan admin

1. Pada panel hosting, buat database serta user database, dan hubungkan user dengan database tersebut. Catat nama lengkap (kadang memakai prefix akun).
2. Impor `database/schema.sql` lewat phpMyAdmin. Untuk demonstrasi, impor `database/demo.sql` sekali pada database baru.
3. Salin config.example.php menjadi config.php pada folder privat. Isi host, port, nama database, user, password. Gunakan akun database khusus aplikasi; jangan root.
4. Aktifkan HTTPS domain dan set **`cookie_secure => true`**. Server/proxy perlu memberi informasi HTTPS dengan benar. Jangan mematikan pengamanan cookie pada situs HTTP publik; aktifkan HTTPS dahulu.
5. Buat setup_token acak sesuai INSTALL.md, isi config.php, lalu buka `https://domain/setup.php`.
6. Buat akun admin dengan password unik. Kosongkan setup_token dan hapus setup.php setelah sukses. Jangan commit config.php/token/password ke GitHub.
7. Buka login.php dan jalankan checklist di bawah.

Aplikasi hanya memerlukan hak database `SELECT, INSERT, UPDATE, DELETE` untuk runtime setelah schema dibuat. Impor awal memerlukan hak CREATE/INDEX/REFERENCES sesuai panel hosting. Simpan backup SQL sebelum perubahan schema.

## Unggah source ke GitHub

Jalankan dari root source lokal, setelah memastikan config.php tidak akan ikut:

```sh
git init
git add .
git status
```

Pastikan **config/config.php tidak ada dalam daftar staged**. File `.gitignore` sudah mengecualikannya. Jangan menambahkan backup SQL berisi data pribadi/password hash dari instalasi nyata.

```sh
git commit -m "Add PHP MySQL backend and admin authentication"
git branch -M main
git remote add origin https://github.com/USERNAME/e-library-admin.git
git push -u origin main
```

Buat repository tujuan milik sendiri dan ganti USERNAME. Repository berisi source, schema.sql, seed demo, dokumentasi, dan aset. Jika GitHub dipakai upload lewat web, unggah isi paket tanpa config.php; ZIP final memang tidak membawa config.php asli.

## Checklist URL produksi

- Mengunjungi index.php tanpa login diarahkan ke login.php.
- Login berhasil; password salah ditolak; logout menutup akses API.
- Tambah buku di browser A, login di browser B, dan muat Data Buku: data sama.
- Buat transaksi dan pengembalian; stok dan statistik berubah sesuai database.
- Filter/cetak laporan, ekspor CSV dan JSON cadangan berfungsi.
- Menu mobile berfungsi; semua CSS/JS/font/grafik termuat.
- URL `/config/config.php`, `/database/schema.sql`, dan `/app/bootstrap.php` tidak dapat diakses (404/403).
- HTTPS aktif; cookie ELIBRARYSESSID memiliki Secure/HttpOnly/SameSite.
- setup.php sudah dihapus atau menolak pembuatan admin berikutnya.
- Akses langsung halaman pages/data-buku.php berfungsi setelah login.

## Tiga tautan yang dikumpulkan

1. URL hosting aplikasi, misalnya `https://domain-kamu/login.php`.
2. URL repository GitHub, misalnya `https://github.com/USERNAME/e-library-admin`.
3. URL Figma yang sudah dibuat: https://www.figma.com/design/hdXNDcBzO6hDmFV3FsbxOe/Untitled?node-id=0-1

Berikan akun demo kepada dosen melalui kolom/pesan yang sesuai secara terpisah. Akun admin dapat mengubah data; gunakan database contoh untuk penilaian. Link Figma perlu izin lihat yang sesuai pada akun pemilik. Hosting, GitHub, akses Figma, dan dialog printer tetap perlu diperiksa pada akun/perangkat tujuan.
