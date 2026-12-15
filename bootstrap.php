<?php
declare(strict_types=1);

$autoload = __DIR__ . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit('Jalankan "composer install" terlebih dahulu.');
}
require $autoload;

use CopyKuy\Auth;

date_default_timezone_set('Asia/Jakarta');
Auth::mulaiSesi();

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Untuk endpoint API: wajib login, balas 401 JSON jika belum. */
function api_wajib_login(): array
{
    $u = Auth::pengguna();
    if (!$u) json_out(['ok' => false, 'pesan' => 'Sesi berakhir, silakan login lagi.'], 401);
    return $u;
}
