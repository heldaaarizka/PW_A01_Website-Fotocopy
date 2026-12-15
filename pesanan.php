<?php
require dirname(__DIR__) . '/bootstrap.php';
use CopyKuy\{PesananRepository, PengambilanService};
api_wajib_login();
$id = strtoupper(trim($_GET['id'] ?? ''));
if (!preg_match('/^CK-\d{4}$/', $id)) json_out(['ok' => false, 'pesan' => 'Format ID tidak valid.'], 422);
$p = (new PesananRepository())->cari($id);
if (!$p) json_out(['ok' => false, 'pesan' => 'ID pesanan tidak ditemukan.'], 404);
$p['status_label'] = PengambilanService::label($p['status']);
$p['diambil'] = $p['tanggal_ambil'] !== null;
json_out(['ok' => true, 'pesanan' => $p]);
