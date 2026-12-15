<?php
require __DIR__ . '/bootstrap.php';
use CopyKuy\Auth;
if (Auth::pengguna()) { header('Location: index.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::cekToken($_POST['csrf'] ?? null)) $err = 'Sesi formulir tidak valid, muat ulang halaman.';
    elseif (Auth::login(trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) { header('Location: index.php'); exit; }
    else $err = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk – CopyKuy</title>
<link rel="icon" href="assets/logo.svg">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">
<main class="login">
  <img src="assets/logo.svg" alt="" width="56" height="56">
  <h1>CopyKuy</h1>
  <p class="lead">Masuk sebagai petugas untuk mencatat pengambilan hasil cetak.</p>
  <?php if ($err): ?><div class="alert err" role="alert"><?= e($err) ?></div><?php endif; ?>
  <form method="post" class="panel">
    <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
    <div class="field"><label for="username">Username</label><input id="username" name="username" required autocomplete="username"></div>
    <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
    <button class="btn" type="submit">Masuk</button>
  </form>
</main>
</body>
</html>
