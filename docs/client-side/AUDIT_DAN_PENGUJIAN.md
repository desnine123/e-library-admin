# Audit Progres dan Hasil Pengujian

Tanggal: **12 Desember 2026**. Proyek: E-Library Admin Panel, presensi 11.

## Temuan ZIP awal

ZIP berisi 8 berkas: PERANCANGAN.md, tiga PNG dalam assets, css/style.css, index.html, layout.html, dan pages/data-buku.html. Tidak ditemukan folder JavaScript, Chart.js, localStorage, atau implementasi transaksi. Dashboard dan Data Buku adalah slicing statis; statistik dan baris tabel merupakan angka contoh. Menu kategori, anggota, transaksi, laporan, dan profil masih aria-disabled. Grafik masih placeholder. Tombol tambah/edit/hapus, pencarian, filter, ekspor, dan pagination belum memiliki handler.

Milestone 1 tersedia dalam dokumen/gambar. Milestone 2 sudah memiliki kerangka Grid/Flexbox dengan breakpoint responsif, tetapi interaksi menu mobile belum ada. Tidak ada hasil Milestone 3 yang dapat diverifikasi dalam ZIP awal.

## Pendekatan kelanjutan

Struktur sidebar/header/workspace/content/footer, kelas CSS, token warna, ukuran, kartu, tombol, sampul buku, tabel dan breakpoint dari slicing awal dipakai kembali. Halaman baru diturunkan dari layout.html. HTML Dashboard dan Data Buku awal tetap menjadi markup awal; app.js mengganti area kontennya dengan data tersimpan saat runtime. style.css diperluas untuk form, modal, grafik, menu mobile, dan cetak. Tidak berpindah framework ataupun mengubah teknologi menjadi backend.

PERANCANGAN.md dan ketiga PNG pada assets dipertahankan **identik byte demi byte** dengan ZIP asli. Seluruh isi versi awal juga diarsipkan dengan struktur asal dalam docs/original untuk perbandingan. Link Figma dan Stitch tidak dapat diakses melalui pembaca halaman saat pengerjaan; kepatuhan visual diperiksa terhadap tiga PNG yang disertakan, bukan diklaim sebagai verifikasi versi terbaru pada akun desain.

## Status keluaran

| Ketentuan | Status dan bukti |
|---|---|
| layout.html wajib | Ada, struktur sidebar/header/content/footer dan navigasi aktif |
| Slicing dan Material Design 3 | Melanjutkan token, font Inter, warna, komponen, dan gambar acuan awal |
| Grid/Flexbox responsif | Diperiksa pada lebar 1440, 768, 390, 320 px |
| Dashboard statistik dan Chart.js | Selesai; 7/30 hari, jumlah dari data transaksi |
| Data Master | CRUD buku/kategori/anggota selesai; validasi dan relasi dijaga |
| Form Input/Edit | Halaman form.html; validasi HTML/JS, pesan error, batal |
| Pencarian/filter/pagination | Aktif; filter status/kategori, pencarian, urutan judul |
| Peminjaman/pengembalian | Aktif; stok dihitung otomatis; tanggal dan duplikasi divalidasi |
| Detail/laporan/cetak | Detail transaksi, laporan buku/peminjaman, cetak, CSV |
| DOM dan localStorage | Aktif; persistence, pesan perubahan tab, perlindungan data rusak |
| Source lengkap | Disertakan beserta vendor lokal, lisensi, tests dan dokumentasi |
| Deployment publik | **Belum dilakukan**; panduan GitHub Pages/Vercel disertakan, belum ada URL produksi |

Implementasi Milestone 2 dan fitur aplikasi Milestone 3 telah selesai dalam paket ini. Ketentuan publikasi Milestone 3 masih perlu dilakukan pada akun/repository tujuan pengguna.

## Pengujian aktual

Pengujian logika: Node.js v24.24.0, `node --test tests/store.test.js`: **8 pengujian lulus, 0 gagal**. Log lengkap pada hasil-uji-domain.txt.

Pengujian browser: Playwright Python, Chromium headless 131 dari paket @sparticuz/chromium 131.0.1, server HTTP statis lokal sementara. Browser bawaan lingkungan tidak lengkap dan unduhan Chrome versi terbaru gagal; browser alternatif berhasil digunakan. Tidak ada dependensi browser pengujian ini yang diperlukan oleh pengguna untuk menjalankan aplikasi.

**13 kelompok pengujian browser lulus**. Log lengkap pada hasil-uji-browser.txt. Skenario meliputi:

1. Dashboard awal tepat 106 eksemplar, 5 anggota, 4 aktif, 1 terlambat. Grafik 7 hari berjumlah 4 peminjaman; pilihan 30 hari memiliki 30 titik.
2. Tabel buku 7 baris pada halaman pertama dan 2 pada halaman kedua. Pencarian judul, filter kategori/status, dan urutan A–Z benar.
3. Tambah dan edit buku/kategori/anggota, penolakan form kosong, serta persistensi setelah refresh.
4. Peminjaman menurunkan stok, pengembalian memulihkan stok; peminjaman judul sama pada anggota sama ditolak; data dengan riwayat tidak dapat dihapus.
5. Hapus ketiga master tanpa relasi berhasil; tombol batal mempertahankan data; kategori terpakai tidak dapat dihapus.
6. Filter laporan status dan tanggal menghasilkan baris yang benar. File CSV diperiksa isinya. Tombol cetak memanggil fungsi print. Media cetak diperiksa dan laporan berhasil dirender menjadi PDF A4 landscape; PDF juga ditinjau visual.
7. Profil tersimpan setelah refresh; JSON cadangan berisi perubahan profil.
8. Input menyerupai HTML dirender sebagai teks, tidak membuat elemen gambar/menjalankan handler.
9. Perubahan pada tab kedua memunculkan pemberitahuan pada tab pertama.
10. Dua belas halaman dibuka pada empat lebar layar; tidak ada overflow mendatar pada dokumen (tabel menggulir di dalam wadahnya). Tombol menu mobile membuka sidebar dan tautan Data Buku berpindah halaman.
11. Seluruh akses di luar origin lokal diblokir pada konteks uji; Chart.js dan font tetap termuat dari vendor lokal.
12. JSON rusak tidak ditimpa seed, dan pesan pemulihan tampil.
13. Tidak ada uncaught JavaScript error atau respons HTTP 4xx/5xx yang teramati pada skenario uji.

Pemeriksaan visual tambahan: Dashboard dan Data Buku pada desktop 1440 px serta mobile 390 px dibandingkan dengan gambar acuan; laporan PDF diperiksa. Chart.js menggunakan animasi bawaan; gambar sesaat saat animasi berjalan bukan nilai akhir grafik.

## Batas yang masih berlaku

- Belum diuji di perangkat Android/iOS fisik, Safari, Firefox, atau printer fisik. Pengujian responsif adalah emulasi viewport Chromium.
- Tombol print dan output PDF diuji; dialog printer sistem operasi tidak diautomasi.
- Belum ada deployment akun GitHub/Vercel maupun pengujian URL produksi.
- localStorage per browser/origin, tidak ada backend, autentikasi, kontrol akses, sinkronisasi perangkat, atau database. Jangan memperlakukan panel ini sebagai sistem produksi multi-pengguna.
- Cadangan JSON tersedia untuk diunduh; fitur impor cadangan belum dibuat karena tidak diminta. Data rusak dipertahankan untuk pemulihan, tidak direset otomatis.
- Data demo bukan salinan statistik mockup. Tidak ada denda karena tidak ditentukan pada perancangan.
- Tidak mengklaim pengujian menyeluruh atas setiap kombinasi input maupun kesamaan pixel dengan desain Figma yang tidak dapat diakses.
