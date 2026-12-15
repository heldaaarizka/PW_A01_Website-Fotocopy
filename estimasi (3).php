<?php
require dirname(__DIR__) . '/bootstrap.php';
use CopyKuy\{Estimator, Validator};
api_wajib_login();

if (($_GET['aksi'] ?? '') === 'antrean') json_out(['ok' => true, 'antrean' => Estimator::antreanSaatIni()]);

$err = Validator::estimasi($_GET);
if ($err) json_out(['ok' => false, 'errors' => $err], 422);
$a = (int)$_GET['antrean']; $p = (int)$_GET['hal_pesanan']; $k = (float)$_GET['kecepatan'];
$menit = Estimator::menit($a, $p, $k);
json_out(['ok' => true, 'menit' => $menit, 'total' => $a + $p, 'selesai_pukul' => date('H:i', time() + $menit * 60)]);
