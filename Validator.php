<?php
declare(strict_types=1);

namespace CopyKuy;

final class Validator
{
    /** @return array<string,string> pesan error per field (kosong = valid) */
    public static function pengambilan(array $in): array
    {
        $err = [];
        $id = strtoupper(trim((string)($in['id_pesanan'] ?? '')));
        $nama = trim((string)($in['nama_pengambil'] ?? ''));
        $tgl = trim((string)($in['tanggal_ambil'] ?? ''));

        if ($id === '') $err['id_pesanan'] = 'ID pesanan wajib diisi.';
        elseif (!preg_match('/^CK-\d{4}$/', $id)) $err['id_pesanan'] = 'Format ID pesanan: CK-0001.';

        if ($nama === '') $err['nama_pengambil'] = 'Nama pengambil wajib diisi.';
        elseif (mb_strlen($nama) < 3) $err['nama_pengambil'] = 'Nama minimal 3 karakter.';
        elseif (mb_strlen($nama) > 100) $err['nama_pengambil'] = 'Nama maksimal 100 karakter.';

        $d = \DateTime::createFromFormat('Y-m-d', $tgl);
        if ($tgl === '') $err['tanggal_ambil'] = 'Tanggal ambil wajib diisi.';
        elseif (!$d || $d->format('Y-m-d') !== $tgl) $err['tanggal_ambil'] = 'Tanggal tidak valid.';
        elseif ($tgl > date('Y-m-d')) $err['tanggal_ambil'] = 'Tanggal ambil tidak boleh di masa depan.';

        return $err;
    }

    public static function estimasi(array $in): array
    {
        $err = [];
        $a = $in['antrean'] ?? ''; $p = $in['hal_pesanan'] ?? ''; $k = $in['kecepatan'] ?? '';
        if (!is_numeric($a) || (int)$a != $a || $a < 0) $err['antrean'] = 'Isi dengan bilangan bulat 0 atau lebih.';
        if (!is_numeric($p) || (int)$p != $p || $p <= 0) $err['hal_pesanan'] = 'Jumlah halaman harus bilangan bulat lebih dari 0.';
        if (!is_numeric($k) || $k <= 0) $err['kecepatan'] = 'Kecepatan harus lebih dari 0.';
        return $err;
    }
}
