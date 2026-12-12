# Panduan Deployment

Status paket: siap disajikan sebagai website statis. **Belum dipublikasikan ke akun GitHub/Vercel dan belum memiliki URL produksi yang diverifikasi.** Langkah ini membutuhkan akun serta tujuan repository/proyek pemilik. Tidak ada backend, variabel lingkungan, database, atau build yang diperlukan.

## Pilihan A — GitHub Pages

1. Masuk ke GitHub, buat repository, misalnya `e-library-admin`. Untuk GitHub Free pribadi, pilih repository **Public** bila ingin memakai Pages tanpa paket berbayar.
2. Unggah **isi** folder `E-Library-Admin`, bukan ZIP. Pastikan `index.html`, `layout.html`, `css`, `js`, `pages`, `assets`, dan `vendor` berada pada root repository.
3. Sertakan dokumentasi dan folder tests untuk source tugas. Folder `docs/original` hanya arsip implementasi awal.
4. Buka **Settings → Pages → Build and deployment**.
5. Pilih **Deploy from a branch**, branch `main`, folder `/(root)`, kemudian Save.
6. Tunggu deployment selesai. Buka URL yang tampil di halaman Pages, umumnya `https://USERNAME.github.io/e-library-admin/`.
7. Jalankan checklist di bawah. Tautan aplikasi memakai path relatif agar dapat berjalan pada subfolder repository.

Jika memakai Git lokal, dari root proyek:

```sh
git init
git add .
git commit -m "Complete E-Library milestones 2 and 3"
git branch -M main
git remote add origin https://github.com/USERNAME/e-library-admin.git
git push -u origin main
```

Ganti `USERNAME` dan nama repository sesuai akun. Perintah ini dijalankan pengguna pada repository tujuan, belum dieksekusi pada akun mana pun dalam penyiapan ZIP.

## Pilihan B — Vercel

1. Unggah source ke repository GitHub milik Anda seperti langkah di atas.
2. Masuk Vercel → **Add New / Project** → impor repository tersebut.
3. Root Directory adalah folder yang langsung berisi `index.html`.
4. Pilih Framework Preset **Other**. Tidak ada Build Command maupun Install Command; biarkan kosong/nonaktif. Output Directory adalah root source (`.`) bila diminta.
5. Deploy, lalu buka URL yang diberikan Vercel.
6. Jika mendapati 404, periksa Root Directory dan keberadaan `index.html`; jangan mengatur output ke `dist` karena proyek ini tidak menghasilkan folder build.

## Checklist setelah terbit

- Buka Dashboard dan `layout.html` langsung melalui URL produksi.
- Semua menu berpindah halaman tanpa 404; akses langsung `pages/data-buku.html` juga berfungsi.
- Tambahkan buku/anggota dan refresh: perubahan tetap ada pada browser yang sama.
- Buat peminjaman, lakukan pengembalian, cek perubahan stok dan dashboard.
- Filter laporan, unduh CSV, buka print preview / simpan PDF.
- Buka dari ponsel: tombol menu menampilkan navigasi, tabel dapat digeser mendatar.
- Buka console/network browser: tidak ada error JavaScript atau aset lokal hilang.

Data localStorage **berbeda pada setiap origin/perangkat**. Data di localhost tidak ikut diunggah, dan pengunjung baru mendapatkan seed demo. ZIP tidak berisi data pribadi yang diinput pada browser Anda. Simpan URL produksi dan repository untuk bukti pengumpulan dosen setelah checklist lulus.

## Referensi resmi

Diakses 12 Desember 2026:
- https://docs.github.com/en/pages/quickstart
- https://vercel.com/docs/deployments
- https://www.chartjs.org/docs/latest/getting-started/
