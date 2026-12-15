<?php
declare(strict_types=1);

namespace CopyKuy;

final class Estimator
{
    /** menit = ceil((antrean + halaman pesanan) / kecepatan) */
    public static function menit(int $antrean, int $halaman, float $kecepatan): int
    {
        return (int)ceil(($antrean + $halaman) / $kecepatan);
    }

    /** Total halaman pesanan yang masih menunggu/diproses (antrean mesin). */
    public static function antreanSaatIni(): int
    {
        return (int)Database::koneksi()
            ->query("SELECT COALESCE(SUM(jumlah_halaman),0) FROM pesanan WHERE status IN ('pesanan_diterima','diproses')")
            ->fetchColumn();
    }
}
