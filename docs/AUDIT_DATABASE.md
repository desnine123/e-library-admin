# Audit Akhir — Versi Database

Tanggal penyusunan: **12 Desember 2026**. Source: kelanjutan E-Library-Admin_Final, presensi 11.

## Perubahan yang selesai

1. Penyimpanan localStorage diganti API PHP native + PDO, dengan database relasional MySQL/MariaDB. UI lama tetap memakai CSS/komponen Material Design 3 dan Chart.js.
2. Struktur SQL untuk categories, books, members, loans, admins, app_meta, auth_attempts. Foreign key, auto increment, unique constraints, indeks serta transaksi InnoDB disertakan.
3. CRUD dan transaksi divalidasi pada server. Stok dihitung dari total eksemplar dan pinjaman aktif. Semua penulisan aplikasi memakai kunci revisi sehingga dua sesi tidak menimpa perubahan yang belum dibaca.
4. Login/logout, password hash, session cookie HttpOnly/SameSite, penggantian password dengan invalidasi sesi lain, CSRF token, pembatasan percobaan login, dan installer admin pertama ber-token.
5. Dashboard, form, pencarian, filter, pagination, detail, laporan/cetak, CSV, dan JSON cadangan memakai data yang berasal dari database.
6. public/ menjadi document root; config/app/database berada di luar akses web. config.php asli dikecualikan dari Git dan ZIP. Server demo PHP memakai router.php agar URL tidak ditemukan mendapat 404.
7. Dokumen instalasi XAMPP/PHP, hosting PHP–MySQL, demo, dan tambahan ERD/API disertakan. PERANCANGAN.md dan ketiga PNG asli tetap identik byte demi byte dengan ZIP masukan. Dokumen client-side lama disimpan sebagai arsip, bukan panduan versi akhir.

## Lingkungan uji aktual

- PHP **8.4.27**, PDO_MYSQL.
- **MariaDB 11.8.9**, InnoDB, utf8mb4, koneksi TCP localhost.
- Server pengembangan PHP dengan **4 worker** untuk pengujian request bersamaan.
- Playwright Python + Chromium headless **131**.
- Database baru khusus uji, tanpa data pengguna nyata.

Database MariaDB benar-benar dijalankan; hasil ini bukan mock atau pengujian localStorage. Socket Unix dibatasi oleh lingkungan kerja sehingga koneksi uji dialihkan ke TCP localhost. Konfigurasi runtime, kredensial uji acak, binary browser/PHP/database dan file database uji tidak dimasukkan ke ZIP.

## Hasil

**16 kelompok uji integrasi/browser lulus**, ditambah **1 pemeriksaan penyimpanan hash dan persistensi setelah restart database**. Log pelaksanaan tersedia di `hasil-uji-database.txt`.

| Skenario | Hasil |
|---|---|
| API tanpa login; halaman privat | API 401, halaman diarahkan ke login |
| Akses config/app/database melalui URL | 404 pada document root public |
| Token installer salah/benar; instalasi kedua | Ditolak / admin berhasil / installer terkunci |
| Login salah/benar; cookie | Validasi berjalan; HttpOnly dan SameSite=Lax teramati |
| Dashboard dan Chart.js | Seed 106 buku, 5 anggota, 4 aktif, 1 terlambat; periode 7/30 hari benar |
| CSRF dan validasi API | Token salah 403; duplikasi, stock negatif/pecahan/kurang pinjaman, tanggal ilegal ditolak |
| Pencarian, filter, urutan, pagination | Berfungsi pada data dari server |
| Tambah/edit buku, anggota, kategori | Tersimpan; tetap ada setelah refresh |
| Dua konteks browser independen | Membaca data baru yang sama dari database; localStorage kosong |
| Revisi lama | HTTP 409; perubahan sesi terbaru tidak ditimpa |
| Pinjam/kembali dan stok | Stok turun/pulih; pengembalian ganda ditolak |
| Hapus master | Batal mempertahankan data; hapus tanpa relasi berhasil; riwayat/kategori terpakai dilindungi |
| Dua request untuk stok terakhir | Satu 200, satu 409; percobaan ulang tanpa stok 422; hanya satu pinjaman tersimpan |
| Laporan/CSV/PDF | Filter sesuai; isi CSV diverifikasi; tombol print dan media cetak diuji; PDF berhasil dirender |
| Profil dan JSON | Profil tersimpan; backup tidak berisi password/hash |
| Ubah password | Password lama diverifikasi; sesi browser lain mendapat 401; password baru dapat login |
| Input HTML/SQL | HTML menjadi teks; string SQL tidak mengubah struktur database |
| Responsif | 12 halaman pada 1440, 768, 390, 320 px; tidak ada overflow dokumen, tabel memakai area gulir |
| Mobile dan logout | Menu dan navigasi bekerja; logout menutup akses API |
| Pembatasan login | Delapan kegagalan memblokir percobaan berikutnya |
| Error JavaScript | Tidak ada uncaught JavaScript error pada skenario uji |
| Persistensi restart | 11 buku hasil uji tetap ada setelah service database dimatikan lalu dinyalakan kembali |
| Password tersimpan | Nilai database berupa hash bcrypt, bukan password plaintext |

Pemeriksaan tambahan: seluruh file PHP distribusi lulus `php -l`, tiga file JavaScript lulus `node --check`, serta link/aset lokal HTML/PHP diperiksa keberadaannya. config.php uji bukan bagian distribusi.

## Koreksi selama pengujian

- Server PHP bawaan mengalihkan URL berkas tidak ditemukan ke index.php. Ditambahkan router development agar path privat/tidak ada mengembalikan 404, tanpa mengubah jalur produksi.
- Kode kategori pada backend dinormalisasi menjadi empat digit (KT-0004). Skenario uji lama disesuaikan dari format tiga digit; relasi database tetap integer.
- Panduan lama yang memakai Live Server/GitHub Pages dipindahkan ke arsip dan diganti petunjuk PHP–MySQL.

## Batas verifikasi dan pekerjaan eksternal

- **Belum di-hosting publik** dan belum diunggah ke repository GitHub tujuan. Akun/tujuan hosting dan GitHub belum diberikan. Tidak ada URL produksi yang diklaim telah diuji.
- Diuji dengan MariaDB sebagai database kompatibel MySQL. MySQL Oracle 8 belum dijalankan langsung di sini; schema tidak memakai fitur khusus MariaDB.
- Belum diuji pada XAMPP Windows, Apache/Nginx hosting tujuan, browser Safari/Firefox, atau perangkat ponsel fisik. Pengujian mobile memakai viewport Chromium.
- Secure cookie harus diaktifkan pada hosting HTTPS; lingkungan uji HTTP lokal memakai cookie_secure=false. TLS/sertifikat hosting belum diverifikasi.
- Cetak diuji lewat pemanggilan print dan PDF browser, bukan printer fisik.
- CLI pemulihan password tersedia dan lulus syntax check; alur interaktif terminal pemilik belum diuji. Masa tunggu rate limit dan timeout session dikonfigurasi tetapi tidak diuji dengan menunggu 15/30 menit.
- Tidak ada migrasi otomatis data lama dari localStorage, impor JSON melalui UI, manajemen banyak admin/role, atau notifikasi realtime. Data baru terlihat saat halaman dimuat ulang/dinavigasikan.
- API mengirim snapshot penuh untuk skala tugas; belum diuji beban besar atau pengguna massal.

## Pengulangan

Ikuti tests/README.md dengan database kosong khusus pengujian. Jangan menjalankan tests pada database demo dosen/produksi. Untuk memeriksa restart, simpan jumlah buku melalui API/SQL, restart service database, lalu bandingkan jumlah dan isi data. Arsip uji client-side tidak dihitung sebagai kelulusan versi ini.
