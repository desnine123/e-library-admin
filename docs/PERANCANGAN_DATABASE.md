# Tambahan Perancangan: PHP–MySQL

Dokumen ini melengkapi PERANCANGAN.md asli tanpa mengubahnya. Pada tahap akhir, kebutuhan berubah dari client-side menjadi aplikasi dengan database. Teknologi akhir: HTML5/CSS3/JavaScript/Chart.js + PHP native (PDO) + MySQL/MariaDB.

## Alur aplikasi

Browser menampilkan komponen dari desain awal. Setelah login, JavaScript mengambil data melalui API same-origin PHP. PHP memvalidasi session dan menjalankan query terparameter ke database. CRUD tidak lagi menulis localStorage. Tanggal bisnis mengikuti server Asia/Jakarta.

```mermaid
flowchart TD
    A[Browser admin] --> B[Login dan session PHP]
    B --> C[API terautentikasi]
    C --> D{Baca atau ubah?}
    D -->|Baca| E[Snapshot konsisten]
    D -->|Ubah| F[CSRF dan validasi server]
    F --> G[Kunci revisi dan transaksi SQL]
    G --> H[(MySQL / MariaDB)]
    E --> H
    H --> I[JSON ke antarmuka]
```

## ERD implementasi

```mermaid
erDiagram
    CATEGORIES ||--o{ BOOKS : kategori
    BOOKS ||--o{ LOANS : dipinjam
    MEMBERS ||--o{ LOANS : meminjam
    CATEGORIES {
        int id PK
        varchar name UK
    }
    BOOKS {
        int id PK
        int category_id FK
        varchar title
        varchar author
        varchar publisher
        smallint publication_year
        int stock
    }
    MEMBERS {
        int id PK
        varchar name
        varchar email UK
        varchar phone
    }
    LOANS {
        int id PK
        int member_id FK
        int book_id FK
        date borrowed_at
        date due_at
        date returned_at
    }
```

Tabel pendukung: `admins` menyimpan akun/password_hash/session_version; `app_meta` menyimpan revisi data; `auth_attempts` membatasi percobaan login berdasarkan hash alamat IP. Tabel pendukung tidak menambah relasi bisnis yang tidak ada pada perancangan awal.

ID database bertipe integer AUTO_INCREMENT. API menampilkan kode seperti BK-0001, KT-0001, AGT-0001, PNJ-0001 agar UI tetap familiar. ID yang pernah dihapus tidak dipakai ulang oleh aplikasi. Tidak ada kolom stok tersedia terpisah: stok tersedia dihitung dari stock dikurangi jumlah loans dengan returned_at NULL.

## Aturan transaksi

Semua penulisan aplikasi memakai transaksi InnoDB dan mengunci baris `app_meta` lewat SELECT FOR UPDATE. Revisi dari browser harus sama dengan revisi server. Setelah validasi berhasil, server memperbarui data dan revisi dalam satu transaksi. Bila revisi usang, server membalas HTTP 409 tanpa menimpa data. Pola kunci global ini sederhana untuk skala tugas; aplikasi besar sebaiknya memakai kontrol konkurensi per entitas.

Saat pinjam, server memeriksa anggota, buku, ketersediaan, duplikasi pinjaman aktif, tanggal pinjam dan jatuh tempo. Saat kembali, server memeriksa transaksi belum kembali dan tanggal kembali berada di antara tanggal pinjam dan hari ini. Buku/anggota dengan riwayat serta kategori terpakai tidak dapat dihapus. Foreign key SQL memperkuat relasi tersebut.

## API

Endpoint: `public/api/index.php`. Tidak menerima akses tanpa session admin.

| Metode / action | Fungsi |
|---|---|
| GET | Snapshot database + CSRF token; tanpa hash password |
| POST save | Tambah/edit books, categories, members |
| POST delete | Hapus data master yang tidak berelasi |
| POST borrow | Catat peminjaman |
| POST return | Catat pengembalian |
| POST profile | Ubah profil admin yang login |
| POST password | Ganti password dan invalidasi sesi lain |
| POST logout | Hapus session dan cookie |

POST memakai JSON serta header X-CSRF-Token. Mutasi data menyertakan revision. Error: 401 belum login, 403 CSRF, 409 revisi usang, 422 validasi/relasi, 503 konfigurasi/database bermasalah. Detail query/kredensial tidak ditampilkan pada browser.

## Pengamanan dasar

Password memakai password_hash/password_verify. Cookie HttpOnly, SameSite=Lax dan Secure untuk HTTPS. Session ID diganti saat login; idle timeout 30 menit dan batas absolut 8 jam. Prepared statements PDO digunakan untuk nilai input; nama tabel hanya dipilih dari whitelist. Teks pengguna di-escape sebelum ditampilkan. Ekspor CSV memberi prefix pada nilai yang berpotensi menjadi formula spreadsheet.

Konfigurasi privat berada di luar public; config.php dikecualikan dari Git. setup.php membutuhkan token acak dari config dan hanya dapat membuat admin pertama. Delapan kegagalan login pada satu IP dalam jendela 15 menit memblokir percobaan berikutnya. Token instalasi dikosongkan dan installer dihapus setelah pemasangan.

Ini implementasi tugas dengan satu admin awal; belum ada pengelolaan banyak role, reset password via email, audit trail perubahan, atau sinkronisasi realtime. Snapshot lengkap cocok untuk dataset demonstrasi kecil.
