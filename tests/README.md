# Menjalankan Uji Integrasi

Pengujian memakai PHP dan database sungguhan melalui HTTP. Skenario membuat dan mengubah data serta mengganti password admin. **Gunakan database baru khusus pengujian**, bukan akun/hosting produksi. Script tidak menghapus atau mereset database otomatis.

1. Buat database pengujian kosong. Impor schema.sql lalu demo.sql sekali.
2. Buat config/config.php dengan database tersebut dan setup_token acak minimal 32 karakter; belum boleh ada admin.
3. Jalankan PHP dengan document root public. Untuk uji konkurensi lokal di Linux, gunakan beberapa worker (`PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8000 -t public public/router.php`) atau Apache/PHP-FPM. Server development worker tunggal tetap menguji penolakan revisi tetapi menyerialkan request pada server.
4. Siapkan Python dan Playwright: `pip install playwright` lalu `playwright install chromium`.
5. Isi environment berikut di terminal pengujian: BASE_URL (contoh http://127.0.0.1:8000), ELIBRARY_SETUP_TOKEN (sama dengan config.php), ELIBRARY_TEST_PASSWORD (password acak 12–60 karakter). Jangan commit nilainya.
6. Jalankan `python tests/integration_test.py`. CHROMIUM_PATH opsional untuk binary Chromium terpasang.

Hasil sukses berupa baris PASS dan ringkasan JSON. Setelah selesai, database pengujian memiliki data uji; gunakan database pengujian baru untuk pengulangan. Admin dibuat dengan email admin-test@example.com dari script dan password acak dari environment; script kemudian menggantinya dan menguji pembatasan login. Akun ini bukan akun bawaan aplikasi.

Arsip tests client-side pada docs/client-side bukan pengujian versi database. Bukti pelaksanaan versi ini ada di docs/AUDIT_DATABASE.md dan log pendampingnya.
