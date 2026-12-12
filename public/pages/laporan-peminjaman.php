<?php require_once dirname(__DIR__,2).'/app/bootstrap.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="E-Library Admin Panel - sistem informasi perpustakaan digital.">
  <title>Laporan Peminjaman | E-Library</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body data-page="laporan-peminjaman">
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>
<div class="app">
  <aside id="sidebar" class="sidebar" aria-label="Navigasi admin">
    <a class="brand" href="../index.php"><span class="brand-icon"><span class="material-symbols-outlined" aria-hidden="true">local_library</span></span><span>E-Library<small>Admin Panel Perpustakaan</small></span>
      </a>
    <nav aria-label="Menu utama"><a class="nav-link " href="../index.php"><span class="material-symbols-outlined" aria-hidden="true">dashboard</span>Dashboard</a><p class="nav-group">Data Master</p><a class="nav-link " href="../pages/data-buku.php"><span class="material-symbols-outlined" aria-hidden="true">menu_book</span>Data Buku</a><a class="nav-link " href="../pages/kategori.php"><span class="material-symbols-outlined" aria-hidden="true">category</span>Kategori Buku</a><a class="nav-link " href="../pages/anggota.php"><span class="material-symbols-outlined" aria-hidden="true">group</span>Data Anggota</a><p class="nav-group">Transaksi</p><a class="nav-link " href="../pages/peminjaman.php"><span class="material-symbols-outlined" aria-hidden="true">outbox</span>Peminjaman</a><a class="nav-link " href="../pages/pengembalian.php"><span class="material-symbols-outlined" aria-hidden="true">move_to_inbox</span>Pengembalian</a><p class="nav-group">Laporan</p><a class="nav-link active" href="../pages/laporan-peminjaman.php" aria-current="page"><span class="material-symbols-outlined" aria-hidden="true">assessment</span>Laporan Peminjaman</a><a class="nav-link " href="../pages/laporan-buku.php"><span class="material-symbols-outlined" aria-hidden="true">summarize</span>Laporan Buku</a><p class="nav-group">Pengaturan</p><a class="nav-link " href="../pages/profil.php"><span class="material-symbols-outlined" aria-hidden="true">manage_accounts</span>Profil Admin</a></nav>
    <button class="button logout-button" type="button" data-action="logout">Keluar</button><p class="sidebar-note">Sistem Informasi<br>Perpustakaan Digital</p>
  </aside>
  <div class="workspace">
    <header class="header"><button class="icon-button menu-toggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false"><span class="material-symbols-outlined" aria-hidden="true">menu</span></button>
      <div class="breadcrumb" aria-label="Breadcrumb"><span>Perpustakaan</span><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span><strong>Laporan Peminjaman</strong></div>
      <div class="header-actions">
        <button class="icon-button notification" type="button" aria-label="Notifikasi"><span class="material-symbols-outlined" aria-hidden="true">notifications</span></button>
        <a class="profile" href="../pages/profil.php"><span class="avatar">AP</span><div class="profile-info"><strong>Admin Perpustakaan</strong><small>Administrator</small></div><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></a>
      </div>
    </header>
    <main class="content" id="main-content"><p role="status">Memuat data perpustakaan…</p></main>
    <footer class="footer"><span>&copy; 2026 E-Library. Sistem Informasi Perpustakaan Digital.</span><span>Presensi 11 &bull; Pemrograman Web 2</span>
      </footer>
  </div>
</div>
<div id="toast" role="status" aria-live="polite"></div><dialog id="confirm-dialog" aria-labelledby="dialog-title"></dialog><noscript><p class="notice">Aktifkan JavaScript untuk menjalankan aplikasi.</p></noscript><script src="../vendor/chart.umd.js" defer></script><script src="../js/store.js" defer></script><script src="../js/api.js" defer></script><script src="../js/app.js" defer></script></body>
</html>
