<?php
require dirname(__DIR__) . '/bootstrap.php';
use CopyKuy\PesananRepository;
api_wajib_login();
$r = new PesananRepository();
json_out(['ok' => true, 'statistik' => $r->statistik(), 'pesanan' => $r->siapDiambil()]);
