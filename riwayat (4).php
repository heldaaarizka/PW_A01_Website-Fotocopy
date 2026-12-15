<?php
require dirname(__DIR__) . '/bootstrap.php';
use CopyKuy\PesananRepository;
api_wajib_login();
json_out(['ok' => true, 'riwayat' => (new PesananRepository())->riwayatPengambilan(trim($_GET['q'] ?? ''))]);
