<?php
declare(strict_types=1);

namespace CopyKuy;

final class Auth
{
    public static function mulaiSesi(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }
    }

    public static function login(string $username, string $password): bool
    {
        $st = Database::koneksi()->prepare('SELECT * FROM pengguna WHERE username = ?');
        $st->execute([$username]);
        $u = $st->fetch();
        if (!$u || !password_verify($password, $u['password_hash'])) return false;
        session_regenerate_id(true);
        $_SESSION['pengguna'] = ['id' => (int)$u['id'], 'nama' => $u['nama'], 'peran' => $u['peran']];
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function pengguna(): ?array
    {
        return $_SESSION['pengguna'] ?? null;
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function cekToken(?string $t): bool
    {
        return is_string($t) && hash_equals($_SESSION['csrf'] ?? '', $t);
    }
}
