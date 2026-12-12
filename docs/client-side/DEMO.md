# Alur Demonstrasi (sekitar 8–10 menit)

1. **Perancangan (1 menit).** Buka PERANCANGAN.md, tunjukkan hierarki menu, ERD, alur pengguna, dan ketiga gambar assets. Jelaskan implementasi mengikuti palet biru #245BC1, latar #F5F7FB, font Inter, kartu dan tombol membulat.
2. **Milestone 2 (1 menit).** Buka layout.html. Tunjukkan sidebar, header, content, footer, lalu kecilkan layar untuk tombol navigasi mobile. CSS menggunakan Grid dan Flexbox.
3. **Dashboard (1 menit).** Buka index.html. Tunjukkan 9 judul/106 eksemplar pada data awal, 5 anggota, 4 peminjaman aktif dan 1 terlambat. Ubah grafik 7 menjadi 30 hari. Angka akan berubah jika data demo sudah diedit.
4. **Data Master (2 menit).** Tambah kategori “Referensi”, anggota contoh, lalu buku baru dengan stok 2. Cari judulnya, ubah penerbit atau stok, dan refresh. Tunjukkan filter kategori/status, urutan judul dan pagination pada koleksi.
5. **Validasi (1 menit).** Coba kirim form kosong atau email tidak valid. Coba hapus kategori yang masih dipakai: tampil pesan, data tidak terhapus. Buku/anggota tanpa riwayat dapat dihapus dengan konfirmasi.
6. **Transaksi (1 menit).** Pinjam buku baru kepada anggota contoh. Stok tersedia turun 1. Buka detail transaksi, lakukan pengembalian, stok kembali. Coba peminjaman ganda sebelum pengembalian untuk melihat validasi.
7. **Laporan (1 menit).** Filter laporan peminjaman berdasarkan status dan tanggal pinjam. Ekspor CSV lalu Cetak Laporan → Save as PDF. Laporan buku merangkum total dan ketersediaan. Seluruh hasil filter masuk ekspor/cetak.
8. **Penutup (1 menit).** Buka Profil Admin, ubah nama, unduh JSON cadangan. Jelaskan data hanya pada browser/origin yang sama; tanpa backend/login. Tunjukkan source store.js dan app.js, serta hasil pengujian. Untuk bukti deployment, tampilkan URL produksi setelah panduan DEPLOYMENT.md dijalankan.

Jangan memakai angka mockup sebagai hasil perhitungan nyata. Tanggal transaksi contoh mengikuti hari inisialisasi pertama. Gunakan browser/profil baru untuk memulai demo bersih, bukan menghapus data penting yang sudah digunakan.
