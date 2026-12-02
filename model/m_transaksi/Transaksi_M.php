<?php
class Transaksi_M extends Model
{
    // Menampilkan semua data transaksi sewa
    public function dataSewa()
    {
        $sql = $this->db->prepare(
            "SELECT
                s.kode_sewa,
                s.tgl_mulai,
                s.tgl_selesai,
                s.wkt_ambil,
                s.status_sewa,
                s.user_plg,
                p.nm_lngkp070,
                p.no_hp070,
                GROUP_CONCAT(
                    CONCAT(m.no_plat, ' - ', m.nm_mobil)
                    SEPARATOR ', '
                ) AS mobil_disewa
             FROM sewa s
             JOIN penyewa p
                ON s.user_plg = p.user_plg070
             JOIN pilih pl
                ON s.kode_sewa = pl.kode_sewa
             JOIN mobil m
                ON pl.no_plat = m.no_plat
             GROUP BY
                s.kode_sewa,
                s.tgl_mulai,
                s.tgl_selesai,
                s.wkt_ambil,
                s.status_sewa,
                s.user_plg,
                p.nm_lngkp070,
                p.no_hp070
             ORDER BY s.tgl_mulai DESC"
        );

        $sql->execute();

        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Memverifikasi transaksi sewa
    public function verifikasi($kode_sewa)
    {
        $sql = $this->db->prepare(
            "UPDATE sewa SET
                status_sewa = 'Verifikasi'
             WHERE kode_sewa = ?
             AND status_sewa = 'Diajukan'"
        );

        $sql->bind_param("s", $kode_sewa);

        return $sql->execute();
    }

    // Membatalkan verifikasi transaksi sewa
    public function batalVerifikasi($kode_sewa)
    {
        $sql = $this->db->prepare(
            "UPDATE sewa SET
                status_sewa = 'Diajukan'
             WHERE kode_sewa = ?
             AND status_sewa = 'Verifikasi'"
        );

        $sql->bind_param("s", $kode_sewa);

        return $sql->execute();
    }
}
