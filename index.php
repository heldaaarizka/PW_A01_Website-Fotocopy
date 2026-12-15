<?php
require __DIR__ . '/bootstrap.php';
use CopyKuy\Auth;
$u = Auth::pengguna();
if (!$u) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= e(Auth::token()) ?>">
<title>CopyKuy – Pengambilan Pesanan</title>
<link rel="icon" href="assets/logo.svg">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="#dashboard"><img src="assets/logo.svg" alt="" width="40" height="40"><span>CopyKuy<small>Modul Pengambilan</small></span></a>
  <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false">Menu</button>
  <nav id="nav" aria-label="Menu utama">
    <a href="pages/dashboard.php" data-page="dashboard">Dashboard</a>
    <a href="pages/estimasi.php" data-page="estimasi">Estimasi</a>
    <a href="pages/pengambilan.php" data-page="pengambilan">Pengambilan</a>
    <a href="pages/riwayat.php" data-page="riwayat">Riwayat</a>
    <span class="user"><?= e($u['nama']) ?> (<?= e($u['peran']) ?>) · <a href="logout.php">Keluar</a></span>
  </nav>
</header>

<main id="konten" tabindex="-1" aria-live="polite"><p class="loading">Memuat…</p></main>

<footer>
  <p>CopyKuy – layanan fotokopi dan print online. Ambil hasil cetak langsung di toko.</p>
  <p>Hilda Rizka Amrillah · 25091397006 · Kelompok A01 · UNESA</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>
