# E-Library Admin Panel — PHP & MySQL

Pemrograman Web 2 • **Presensi 11** • Sistem Informasi Perpustakaan Digital.

Versi ini melanjutkan proyek HTML/CSS/JavaScript sebelumnya dengan **PHP native + PDO + database MySQL/MariaDB**. Tampilan Material Design 3, Chart.js, desain, dan dokumentasi awal dipertahankan. Data utama tidak lagi menggunakan localStorage. Akun admin, buku, kategori, anggota, peminjaman dan pengembalian tersimpan terpusat di database.

## Mulai dari sini

1. Baca **INSTALL.md** untuk XAMPP atau PHP lokal dan pembuatan admin.
2. Baca **DEPLOYMENT.md** untuk hosting PHP–MySQL dan tautan pengumpulan.
3. Ikuti **DEMO.md** untuk demonstrasi.
4. Lihat **docs/AUDIT_DATABASE.md** untuk perubahan dan hasil uji aktual.

**Jangan jalankan dengan Live Server.** Versi ini memerlukan PHP dan database aktif. Tidak ada akun/password bawaan. Admin pertama dibuat lewat installer ber-token yang hanya dapat digunakan sebelum ada akun admin.

## Fitur

- Login/logout admin memakai session server, password hash, pembatasan percobaan login, CSRF token, serta ubah password.
- Dashboard dengan statistik database, grafik 7/30 hari dan ringkasan harian.
- CRUD buku, kategori, anggota; pencarian, filter status/kategori, pengurutan judul, pagination.
- Form tambah/edit dengan validasi di browser **dan server**.
- Peminjaman dan pengembalian atomik; stok tersedia = total eksemplar dikurangi pinjaman aktif.
- Penolakan peminjaman ganda untuk anggota/judul yang sama; proteksi data berelasi.
- Detail, laporan buku dan peminjaman, rentang tanggal pinjam, ekspor CSV, cetak/PDF.
- Profil admin tersimpan di database. Perubahan password mengakhiri sesi lain.
- JSON cadangan data operasional tanpa hash password; cadangan SQL lengkap melalui phpMyAdmin.
- Tata letak responsif, menu mobile, Chart.js dan font lokal.

## Struktur

```text
E-Library-Admin-PHP/
  app/                bootstrap, autentikasi, repository/validasi SQL
  config/             config.example.php; buat config.php sendiri
  database/           schema.sql dan demo.sql opsional
  public/             SATU-SATUNYA document root website
    index.php         dashboard
    login.php         login admin
    setup.php         admin pertama (hapus setelah instalasi)
    layout.html       output layout Milestone 2
    pages/            master, transaksi, laporan, profil, form
    api/index.php     GET snapshot dan POST mutasi
    css/, js/         tampilan lama yang diperluas
    vendor/, assets/  library lokal, lisensi, gambar desain
  assets/             salinan gambar asli untuk tautan PERANCANGAN.md
  tests/              pengujian integrasi/database/browser
  docs/               audit database serta arsip tahap sebelumnya
  PERANCANGAN.md      dokumen awal yang tidak diubah
  INSTALL.md, DEPLOYMENT.md, DEMO.md
```

`config.php` berisi rahasia: tidak disertakan dalam paket dan diabaikan Git. Hanya folder `public/` boleh disajikan oleh web server. Folder lainnya ditempatkan di luar document root. Proyek tidak memakai Composer/npm untuk runtime, sehingga tidak ada proses build.

## Perubahan perilaku dari versi sebelumnya

Data dari browser berbeda sekarang membaca database yang sama setelah halaman dimuat ulang/dinavigasikan. Tidak ada sinkronisasi realtime/push. Bila ada perubahan sejak halaman dibuka, penyimpanan versi lama ditolak dan pengguna diminta memuat ulang. Transaksi database dan kunci revisi mencegah dua operasi aplikasi memakai stok yang sama secara bersamaan.

Tidak ada migrasi otomatis data localStorage lama. `demo.sql` menyediakan seed contoh yang setara; data yang pernah diinput pengguna di versi browser lama tidak diambil atau dihapus. Tidak ada fallback localStorage saat server mati; aplikasi menampilkan error yang bisa ditindaklanjuti.

Tanggal bisnis memakai **Asia/Jakarta** dan tanggal server; browser menerima `serverDate`. API mengirim snapshot dataset untuk kebutuhan tugas berskala kecil, bukan optimasi ribuan/jutaan transaksi. Profil berlaku untuk akun yang sedang login. Satu akun admin dibuat melalui installer; belum ada menu pengelolaan banyak admin, role anggota, notifikasi email, atau denda.

## Pengumpulan

- **Link hosting:** hosting yang benar-benar menjalankan PHP dan MySQL/MariaDB.
- **Link GitHub:** repository source ini, tanpa kredensial/config.php/dump data pribadi.
- **Link Figma:** https://www.figma.com/design/hdXNDcBzO6hDmFV3FsbxOe/Untitled?node-id=0-1

Hosting publik dan repository GitHub belum dibuat dari paket ini. Saat pengumpulan, berikan kredensial demo admin kepada dosen secara terpisah; jangan memasukkan password ke repository publik.
