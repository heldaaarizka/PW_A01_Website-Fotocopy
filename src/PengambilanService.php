<?php
declare(strict_types=1);

namespace CopyKuy;

use PDOException;

final class PengambilanService
{
    /**
     * Catat pengambilan. Status & pembayaran SELALU dibaca dari database,
     * bukan dari isian form, lalu dikunci (FOR UPDATE) agar tidak bisa dobel.
     * @return array{ok:bool,pesan:string,errors?:array}
     */
    public function catat(string $id, string $nama, string $tanggal, int $idPetugas): array
    {
        $db = Database::koneksi();
        $db->beginTransaction();
        try {
            $st = $db->prepare("SELECT p.status, pb.status AS bayar
                                FROM pesanan p JOIN pembayaran pb ON pb.id_pesanan = p.id_pesanan
                                WHERE p.id_pesanan = ? FOR UPDATE");
            $st->execute([$id]);
            $p = $st->fetch();

            if (!$p) return $this->tolak($db, 'id_pesanan', 'ID pesanan tidak ditemukan.');

            $sudah = $db->prepare('SELECT 1 FROM pengambilan WHERE id_pesanan = ?');
            $sudah->execute([$id]);
            if ($sudah->fetchColumn()) return $this->tolak($db, 'id_pesanan', 'Pesanan ini sudah diambil.');

            if ($p['status'] !== 'selesai') {
                return $this->tolak($db, 'id_pesanan', 'Pesanan berstatus "' . self::label($p['status']) . '", belum bisa diambil.');
            }
            if ($p['bayar'] !== 'lunas') {
                return $this->tolak($db, 'id_pesanan', 'Pembayaran belum lunas. Pengambilan ditolak.');
            }

            $db->prepare('INSERT INTO pengambilan (id_pesanan, nama_pengambil, tanggal_ambil, id_petugas) VALUES (?,?,?,?)')
               ->execute([$id, $nama, $tanggal, $idPetugas]);
            $db->commit();
            return ['ok' => true, 'pesan' => "Pengambilan tercatat. Hasil cetak $id diserahkan kepada $nama."];
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            return ['ok' => false, 'pesan' => 'Terjadi kesalahan database, coba lagi.'];
        }
    }

    private function tolak(\PDO $db, string $field, string $msg): array
    {
        $db->rollBack();
        return ['ok' => false, 'pesan' => 'Pengambilan ditolak.', 'errors' => [$field => $msg]];
    }

    public static function label(string $s): string
    {
        return [
            'menunggu_pembayaran' => 'Menunggu Pembayaran', 'pesanan_diterima' => 'Pesanan Diterima',
            'diproses' => 'Sedang Diproses', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan',
        ][$s] ?? $s;
    }
}
