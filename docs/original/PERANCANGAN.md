# PERANCANGAN E-LIBRARY ADMIN PANEL

## 1. Deskripsi Sistem

E-Library Admin Panel merupakan sistem informasi perpustakaan digital yang dirancang untuk membantu admin atau petugas perpustakaan dalam mengelola data perpustakaan secara lebih terstruktur.

Sistem ini menyediakan fitur untuk mengelola data buku, kategori buku, anggota, peminjaman, pengembalian, serta laporan. Pada tahap pengembangan ini sistem berfokus pada sisi client-side dengan menggunakan mock data tanpa menggunakan database atau back-end.

Admin Panel dirancang agar informasi penting perpustakaan dapat dilihat melalui satu dashboard serta memiliki navigasi yang sederhana dan mudah digunakan.

---

## 2. Tema Visual

E-Library Admin Panel menggunakan konsep **Material Design 3**.

Konsep Material Design dipilih karena memiliki tampilan yang sederhana, modern, konsisten, dan sesuai untuk aplikasi berbasis dashboard yang memiliki banyak informasi serta menu.

Desain menggunakan beberapa komponen utama seperti:

- Sidebar
- Navigation Bar / Header
- Card
- Button
- Form Input
- Data Table
- Status Chip
- Grafik
- Icon

Tampilan dirancang dengan warna utama biru dan latar belakang terang agar informasi mudah dibaca serta memberikan kesan profesional.

---

## 3. Hierarki Menu

Struktur navigasi E-Library Admin Panel menggunakan sidebar agar admin dapat mengakses setiap fitur utama dengan mudah.

- Dashboard

- Data Master
  - Data Buku
  - Kategori Buku
  - Data Anggota

- Transaksi
  - Peminjaman
  - Pengembalian

- Laporan
  - Laporan Peminjaman
  - Laporan Buku

- Pengaturan
  - Profil Admin

### Penjelasan Menu

**Dashboard**  
Menampilkan ringkasan informasi perpustakaan seperti jumlah buku, jumlah anggota, buku yang sedang dipinjam, buku terlambat, grafik aktivitas peminjaman, dan transaksi terbaru.

**Data Buku**  
Digunakan untuk melihat dan mengelola data koleksi buku. Admin dapat melakukan pencarian, filter kategori, tambah, edit, dan hapus data buku.

**Kategori Buku**  
Digunakan untuk mengelola kategori koleksi buku.

**Data Anggota**  
Digunakan untuk mengelola data anggota perpustakaan.

**Peminjaman**  
Digunakan untuk mencatat dan melihat transaksi peminjaman buku.

**Pengembalian**  
Digunakan untuk mengelola proses pengembalian buku dan melihat status keterlambatan.

**Laporan Peminjaman**  
Menampilkan rangkuman aktivitas peminjaman berdasarkan data transaksi.

**Laporan Buku**  
Menampilkan rangkuman informasi koleksi dan ketersediaan buku.

**Profil Admin**  
Digunakan untuk menampilkan informasi akun admin atau petugas perpustakaan.

---

## 4. ERD (Entity Relationship Diagram)

ERD berikut menggambarkan hubungan data utama yang digunakan pada E-Library Admin Panel.

```mermaid
erDiagram
    KATEGORI ||--o{ BUKU : memiliki
    ANGGOTA ||--o{ PEMINJAMAN : melakukan
    BUKU ||--o{ PEMINJAMAN : dipinjam

    KATEGORI {
        int id_kategori PK
        string nama_kategori
    }

    BUKU {
        int id_buku PK
        int id_kategori FK
        string judul
        string penulis
        string penerbit
        int tahun_terbit
        int stok
    }

    ANGGOTA {
        int id_anggota PK
        string nama
        string email
        string no_telepon
    }

    PEMINJAMAN {
        int id_peminjaman PK
        int id_anggota FK
        int id_buku FK
        date tanggal_pinjam
        date tanggal_kembali
        string status
    }
```

### Penjelasan ERD

- Satu kategori dapat memiliki banyak buku.
- Satu anggota dapat melakukan banyak transaksi peminjaman.
- Satu buku dapat tercatat pada transaksi peminjaman.
- Data peminjaman menghubungkan data anggota dengan buku yang dipinjam.

---

## 5. User Flow

User Flow menggambarkan alur utama admin ketika menggunakan E-Library Admin Panel.

```mermaid
flowchart TD
    A[Admin Membuka E-Library] --> B[Dashboard]

    B --> C[Data Master]
    B --> D[Transaksi]
    B --> E[Laporan]
    B --> F[Pengaturan]

    C --> C1[Data Buku]
    C --> C2[Kategori Buku]
    C --> C3[Data Anggota]

    C1 --> C4[Tambah / Edit / Hapus Buku]
    C2 --> C5[Tambah / Edit / Hapus Kategori]
    C3 --> C6[Tambah / Edit / Hapus Anggota]

    D --> D1[Peminjaman]
    D --> D2[Pengembalian]

    D1 --> D3[Input Peminjaman Buku]
    D2 --> D4[Proses Pengembalian Buku]

    E --> E1[Laporan Peminjaman]
    E --> E2[Laporan Buku]

    F --> F1[Profil Admin]
```

Alur utama dimulai dari Dashboard. Admin kemudian dapat memilih menu Data Master, Transaksi, Laporan, atau Pengaturan melalui sidebar.

---

## 6. UI Wireframe

Wireframe E-Library Admin Panel dibuat menggunakan **Google Stitch** dengan pendekatan Material Design.

Rancangan awal berfokus pada struktur halaman Dashboard dan penempatan komponen utama seperti navigasi sidebar, card statistik, grafik aktivitas peminjaman, serta tabel transaksi terbaru.

### Link Google Stitch

https://stitch.withgoogle.com/projects/9165833850134967325

### Komponen Wireframe

- Sidebar Navigation
- Header
- Dashboard Admin
- Card Ringkasan Statistik
- Grafik Aktivitas Peminjaman
- Ringkasan Aktivitas
- Tabel Peminjaman Terbaru

---

## 7. Design System

Design System E-Library dibuat menggunakan **Figma** dengan menerapkan prinsip Material Design 3.

Design System digunakan sebagai pedoman agar seluruh halaman memiliki tampilan yang konsisten.

### Color Palette

Warna utama menggunakan warna biru sebagai primary color dengan kombinasi warna netral dan background terang.

Warna status menggunakan warna yang berbeda untuk mempermudah identifikasi kondisi data, seperti:

- Hijau untuk status tersedia atau selesai.
- Biru untuk status sedang dipinjam.
- Merah untuk status terlambat atau stok habis.

### Typography

Tipografi menggunakan jenis huruf yang sederhana dan mudah dibaca. Ukuran dan ketebalan teks dibedakan berdasarkan hierarki informasi seperti judul halaman, judul bagian, isi, dan informasi tambahan.

### Komponen Reusable

Komponen yang dirancang untuk digunakan secara konsisten antara lain:

- Primary Button
- Secondary Button
- Form Input
- Search Input
- Dropdown
- Card
- Status Chip
- Data Table
- Icon Button

---

## 8. High-Fidelity UI Design

High-Fidelity Design dibuat menggunakan Figma berdasarkan wireframe dan Design System yang telah ditentukan.

### 8.1 Dashboard E-Library

Halaman Dashboard dirancang untuk memberikan informasi penting perpustakaan secara cepat kepada admin.

Komponen yang tersedia meliputi:

- Total Buku
- Total Anggota
- Buku Sedang Dipinjam
- Buku Terlambat
- Grafik Aktivitas Peminjaman
- Ringkasan Aktivitas Harian
- Tabel Peminjaman Terbaru
- Sidebar Navigation
- Profil Admin

### 8.2 Data Buku

Halaman Data Buku merupakan halaman Data Master yang digunakan untuk mengelola koleksi buku.

Komponen yang tersedia meliputi:

- Search Buku
- Filter Kategori
- Tombol Tambah Buku
- Informasi jumlah koleksi
- Data Table
- Sampul Buku
- Judul Buku
- Kategori
- Penulis
- Stok
- Status
- Tombol Edit
- Tombol Hapus
- Pagination

### 8.3 Sistem Desain

Halaman Sistem Desain digunakan sebagai pedoman visual pengembangan E-Library.

Komponen yang ditampilkan meliputi:

- Color Palette
- Typography
- Button
- Input
- Card
- Status
- Data Table

---

## 9. Link Figma

High-Fidelity UI dan Design System E-Library dapat dilihat melalui link berikut:

https://www.figma.com/design/hdXNDcBzO6hDmFV3FsbxOe/Untitled?node-id=0-1

---

## 10. Screenshot Hasil Rancangan

### Dashboard E-Library

![Dashboard E-Library](assets/dashboard.png)

### Data Buku E-Library

![Data Buku E-Library](assets/data-buku.png)

### Design System E-Library

![Design System E-Library](assets/design-system.png)

---

## 11. Rencana Implementasi

Rancangan pada Milestone 1 akan digunakan sebagai acuan pada tahap pengembangan selanjutnya.

Pada Milestone 2, desain akan diterjemahkan menjadi struktur halaman menggunakan HTML5 dan CSS3 dengan layout responsif.

Pada Milestone 3, sistem akan dilengkapi dengan JavaScript untuk memberikan interaktivitas seperti manipulasi data, validasi form, modal konfirmasi, toggle sidebar, pencarian data, serta grafik menggunakan library client-side.

Data pada tahap pengembangan dapat menggunakan mock data JavaScript atau penyimpanan client-side tanpa memerlukan back-end.

---

## 12. Kesimpulan Perancangan

Perancangan E-Library Admin Panel dibuat sebagai dasar sebelum memasuki tahap implementasi kode. Struktur menu, hubungan data, user flow, wireframe, Design System, serta High-Fidelity UI telah dirancang agar proses pengembangan pada tahap selanjutnya dapat dilakukan secara terarah dan konsisten.

Pendekatan Material Design digunakan untuk menghasilkan Admin Panel yang sederhana, modern, informatif, responsif, dan mudah digunakan.