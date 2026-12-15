<?php
require dirname(__DIR__) . '/bootstrap.php';
use CopyKuy\{Auth, PengambilanService, Validator};
$u = api_wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'pesan' => 'Gunakan metode POST.'], 405);
if (!Auth::cekToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) json_out(['ok' => false, 'pesan' => 'Token keamanan tidak valid.'], 403);

$err = Validator::pengambilan($_POST);
if ($err) json_out(['ok' => false, 'pesan' => 'Periksa kembali isian yang ditandai merah.', 'errors' => $err], 422);

$hasil = (new PengambilanService())->catat(
    strtoupper(trim($_POST['id_pesanan'])), trim($_POST['nama_pengambil']), trim($_POST['tanggal_ambil']), $u['id']
);
json_out($hasil, $hasil['ok'] ? 200 : 422);
