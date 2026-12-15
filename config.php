<?php
// Konfigurasi database. Ubah lewat environment variable atau buat config/local.php
// yang mengembalikan array dengan kunci yang sama (file itu tidak ikut di-commit).
$config = [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('DB_NAME') ?: 'copykuy',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
];
if (is_file(__DIR__ . '/local.php')) {
    $config = array_merge($config, require __DIR__ . '/local.php');
}
return $config;
