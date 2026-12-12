# Urutan Demo Akhir (PHP–MySQL)

1. **Desain** — buka PERANCANGAN.md, gambar assets, dan Figma. Jelaskan perubahan kebutuhan: awalnya localStorage, sekarang ditambah backend PHP dan database relasional.
2. **Database** — buka phpMyAdmin: tunjukkan tabel admins, categories, books, members, loans, app_meta, auth_attempts. Jelaskan relasi kategori–buku dan buku/anggota–peminjaman. Jangan menampilkan config.php atau password hash kepada publik.
3. **Login** — buka link hosting/login.php; login menggunakan akun yang dibuat. Akses panel tanpa login akan diarahkan ke halaman masuk.
4. **Dashboard** — jumlah buku, anggota, pinjaman aktif/terlambat dihitung dari database. Ubah grafik 7/30 hari. Seed awal: 106 eksemplar, 5 anggota, 4 pinjaman aktif dan 1 terlambat.
5. **CRUD** — tambah kategori, anggota dan buku stok 2. Edit buku; cari/filter data. Coba form kosong atau stok negatif untuk memperlihatkan validasi. Hapus data contoh yang belum punya relasi.
6. **Bukti database terpusat** — login di browser kedua/perangkat lain; muat ulang Data Buku untuk melihat buku baru yang sama. Tidak perlu menyalin localStorage.
7. **Transaksi** — pinjam buku baru, stok tersedia turun. Buka detail dan proses kembali; stok pulih. Coba hapus buku bersejarah transaksi: sistem menolak agar riwayat utuh.
8. **Laporan** — filter status dan tanggal pinjam, ekspor CSV, Cetak Laporan → Save as PDF. Filter laporan menggunakan tanggal pinjam, bukan tanggal kembali.
9. **Profil/logout** — ubah nama profil, unduh JSON tanpa hash password, lalu logout. Password dapat diganti; sesi browser lain akan berakhir.
10. **Pengumpulan** — tampilkan link hosting, repository GitHub (tanpa config.php), dan Figma. Sertakan kredensial demo kepada dosen melalui pesan/kolom privat sesuai ketentuan pengumpulan.

Mulai dari database contoh untuk penilaian. Jangan menjalankan pengujian otomatis atau mengimpor demo.sql ulang pada database produksi yang sudah berisi pekerjaan penting.
