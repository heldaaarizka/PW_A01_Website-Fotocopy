<?php
declare(strict_types=1);

namespace CopyKuy;

final class PesananRepository
{
    private const SELECT = "SELECT p.id_pesanan, pl.nama AS pelanggan, p.nama_file, p.jumlah_halaman, p.total, p.status,
                                   pb.status AS pembayaran, pg.tanggal_ambil, pg.nama_pengambil
                            FROM pesanan p
                            JOIN pelanggan pl ON pl.id = p.id_pelanggan
                            JOIN pembayaran pb ON pb.id_pesanan = p.id_pesanan
                            LEFT JOIN pengambilan pg ON pg.id_pesanan = p.id_pesanan";

    public function cari(string $id): ?array
    {
        $st = Database::koneksi()->prepare(self::SELECT . ' WHERE p.id_pesanan = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Pesanan Selesai yang belum diambil. */
    public function siapDiambil(): array
    {
        return Database::koneksi()
            ->query(self::SELECT . " WHERE p.status = 'selesai' AND pg.id IS NULL ORDER BY p.id_pesanan")
            ->fetchAll();
    }

    public function riwayatPengambilan(string $q = ''): array
    {
        $sql = self::SELECT . ' WHERE pg.id IS NOT NULL';
        $par = [];
        if ($q !== '') {
            $sql .= ' AND (p.id_pesanan LIKE ? OR pl.nama LIKE ? OR pg.nama_pengambil LIKE ?)';
            $par = ["%$q%", "%$q%", "%$q%"];
        }
        $st = Database::koneksi()->prepare($sql . ' ORDER BY pg.id DESC');
        $st->execute($par);
        return $st->fetchAll();
    }

    public function statistik(): array
    {
        $siap = $this->siapDiambil();
        $lunas = count(array_filter($siap, fn($r) => $r['pembayaran'] === 'lunas'));
        $sudah = (int)Database::koneksi()->query('SELECT COUNT(*) FROM pengambilan')->fetchColumn();
        return ['siap' => count($siap), 'lunas' => $lunas, 'diambil' => $sudah];
    }
}
