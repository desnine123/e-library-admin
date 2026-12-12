# E-Library Admin Panel

Tugas Pemrograman Web 2 • Presensi **11**  
Topik: Sistem Informasi Perpustakaan Digital • Material Design 3  
HTML5, CSS3, JavaScript, Chart.js 4.4.8, dan localStorage. Seluruh pemrosesan berjalan di browser, tanpa backend/database.

## Mulai demo

1. Ekstrak ZIP, lalu buka folder `E-Library-Admin` di Visual Studio Code.
2. Klik kanan `index.html` → **Open with Live Server**.
3. Gunakan alamat/port yang sama agar data tersimpan tetap terbaca.
4. Alternatif: jalankan `python -m http.server 8000` dari folder proyek dan buka `http://localhost:8000`.

Tidak memerlukan `npm install` atau proses build. Python/Live Server hanya menyajikan file statis, bukan backend aplikasi. Gunakan HTTP melalui server lokal; pembukaan `file://` tidak dijadikan cara demonstrasi karena perilaku localStorage berbeda antarbrowser.

## Fitur

- Dashboard: statistik nyata dari data tersimpan, grafik Chart.js 7/30 hari, ringkasan harian, transaksi terbaru.
- Data Master: CRUD buku, kategori, dan anggota; pencarian dan pagination. Buku memiliki tab status, filter kategori, dan urutan judul.
- Form Input/Edit: halaman `pages/form.html` dengan validasi HTML dan JavaScript, pesan error, serta tombol batal.
- Peminjaman: pilih anggota/buku tersedia, tanggal pinjam/jatuh tempo. Satu transaksi = satu eksemplar.
- Pengembalian: konfirmasi tanggal kembali, stok dipulihkan otomatis; keterlambatan dihitung dari tanggal lokal browser.
- Detail transaksi dan laporan buku/peminjaman. Laporan pinjam dapat difilter status dan rentang **tanggal pinjam**, bukan tanggal kembali. Cetak atau simpan sebagai PDF melalui browser.
- Ekspor CSV mencakup seluruh hasil filter (bukan hanya halaman tabel yang terlihat). Laporan menampilkan semua hasil untuk dicetak.
- Profil admin, cadangan JSON, menu mobile, dukungan keyboard, dan notifikasi transaksi terlambat.
- Chart.js dan font disertakan lokal; aset aplikasi tidak membutuhkan CDN.

## Data demonstrasi dan aturan

Saat pertama kali dibuka: **9 judul, 106 eksemplar, 5 anggota, 5 transaksi (4 aktif, 1 selesai)**. Salah satu transaksi aktif terlambat; Laut Bercerita memiliki 1 eksemplar yang sedang dipinjam sehingga dapat digunakan untuk demo stok habis. Angka lama pada mockup (1.248, 486, dan seterusnya) tidak dipakai sebagai statistik nyata. Judul dari tampilan awal dipertahankan; dua judul teknologi, penerbit, stok, dan kontak merupakan data demonstrasi, bukan katalog terverifikasi.

Tanggal demo dibentuk relatif terhadap tanggal lokal browser **hanya saat inisialisasi pertama**. Refresh tidak mereset data/tanggal. Tidak ada denda karena tidak ditetapkan dalam perancangan. Buku/anggota yang memiliki riwayat transaksi tidak dapat dihapus, termasuk riwayat selesai. Kategori yang dipakai buku juga dilindungi. Stok total tidak boleh lebih kecil dari jumlah peminjaman aktif. Anggota tidak dapat meminjam judul yang sama dua kali secara bersamaan.

Kunci penyimpanan: `elibrary.presensi11.v1`. Data hanya tersedia pada browser dan origin (protokol, domain, port) yang sama. Data Live Server tidak otomatis berpindah ke GitHub Pages/Vercel. Profil merupakan identitas tampilan, bukan login/autentikasi. JSON cadangan dapat diunduh; impor melalui antarmuka belum disediakan. Untuk demo ulang, gunakan profil browser terpisah; jangan hapus data penting tanpa cadangan.

Perubahan dari tab lain memunculkan pesan muat ulang; penyimpanan dari versi lama ditolak. localStorage bukan penyimpanan transaksional multi-pengguna; gunakan satu tab untuk mengedit. Jika data tidak valid atau penyimpanan gagal, aplikasi menampilkan pesan dan tidak sengaja menimpa data lama dengan seed.

## Berkas penting

| Berkas | Fungsi |
|---|---|
| `index.html` | Dashboard |
| `layout.html` | Output wajib Milestone 2; contoh struktur sidebar/header/content/footer |
| `css/style.css` | CSS asli yang diperluas, token Material Design 3, responsif, cetak |
| `js/store.js` | Seed, validasi, CRUD, peminjaman/pengembalian, persistensi |
| `js/app.js` | Render halaman, manipulasi DOM, filter, grafik, modal, ekspor |
| `pages/` | Data Master, transaksi, form, detail, laporan, profil |
| `vendor/` | Chart.js, font lokal, lisensi |
| `assets/` | Tiga gambar desain asli, tanpa perubahan |
| `PERANCANGAN.md` | Dokumen perancangan asli, tanpa perubahan |
| `docs/original/` | Salinan file implementasi awal untuk perbandingan; bukan entry point demo |
| `docs/AUDIT_DAN_PENGUJIAN.md` | Progres awal, perubahan, dan hasil uji |
| `DEPLOYMENT.md` | Panduan GitHub Pages / Vercel |
| `DEMO.md` | Urutan demonstrasi di depan dosen |
| `tests/` | Pengujian logika dan browser yang bisa dijalankan ulang |

## Pengujian ulang

Logika domain (memerlukan Node.js, hanya untuk pengujian):

```sh
node --test tests/store.test.js
```

Browser (skrip otomatis membuat server statis sementara pada port kosong):

```sh
pip install playwright
playwright install chromium
python tests/browser_test.py
```

Pengujian browser memakai konteks browser baru sehingga tidak mengubah data pada browser harian. Opsi `BASE_URL` dan `CHROMIUM_PATH` tersedia lewat environment variable. Lihat hasil pelaksanaan aktual dan batas pengujian pada dokumen audit.
