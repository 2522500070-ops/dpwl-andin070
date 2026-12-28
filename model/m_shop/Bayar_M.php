<?php
class Bayar_M extends Model
{
    // Membuat kode pembayaran otomatis
    public function buat_kode_bayar()
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(kode_bayar, 3) AS UNSIGNED)) AS nomor
                FROM bayar";

        $hasil = $this->db->query($sql);
        $data = $hasil->fetch_assoc();

        $nomor = ($data['nomor'] ?? 0) + 1;

        return 'BY' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    // Menampilkan Daftar Pembayaran
    public function daftarPembayaran($email)
    {
        $stmt = $this->db->prepare(
            "SELECT
                sewa.kode_sewa,
                penyewa.nm_lngkp070 AS nm_lngkp,
                penyewa.no_hp070 AS no_hp,
                sewa.tgl_mulai,
                sewa.tgl_selesai,
                sewa.wkt_ambil,
                sewa.status_sewa,
                GROUP_CONCAT(
                    DISTINCT mobil.nm_mobil
                    SEPARATOR '||'
                ) AS nm_mobil,
                MAX(
                    CASE
                        WHEN mobil.status_unit = 'Disewa' THEN 1
                        ELSE 0
                    END
                ) AS mobil_tidak_tersedia,
                SUM(pilih.hrg_sewa * pilih.n_hari) AS total_sewa,
                SUM(pilih.hrg_sewa * pilih.n_hari) * 30 / 100 AS dp
             FROM sewa
             INNER JOIN penyewa
                ON sewa.user_plg = penyewa.user_plg070
             INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
             INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
             WHERE sewa.user_plg = ?
             GROUP BY
                sewa.kode_sewa,
                penyewa.nm_lngkp070,
                penyewa.no_hp070,
                sewa.tgl_mulai,
                sewa.tgl_selesai,
                sewa.wkt_ambil,
                sewa.status_sewa
             ORDER BY sewa.kode_sewa DESC"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    }

    // Mengecek Kelayakan Pembayaran DP
    public function cekKelayakanDP($email, $kode_sewa)
    {
        $stmt = $this->db->prepare(
            "SELECT
                sewa.status_sewa,
                MAX(
                    CASE
                        WHEN mobil.status_unit = 'Disewa' THEN 1
                        ELSE 0
                    END
                ) AS mobil_tidak_tersedia
             FROM sewa
             INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
             INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
             WHERE sewa.user_plg = ?
             AND sewa.kode_sewa = ?
             GROUP BY sewa.kode_sewa, sewa.status_sewa"
        );

        $stmt->bind_param("ss", $email, $kode_sewa);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $hasil;
    }

    // Menampilkan Data Pembayaran
    public function databyr($email, $kode_sewa)
    {
        $stmt = $this->db->prepare(
            "SELECT
                sewa.*,
                pilih.*,
                penyewa.*,
                penyewa.nm_lngkp070 AS nm_lngkp,
                penyewa.no_hp070 AS no_hp,
                mobil.*
             FROM sewa
             INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
             INNER JOIN penyewa
                ON sewa.user_plg = penyewa.user_plg070
             INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
             WHERE sewa.user_plg = ?
             AND sewa.kode_sewa = ?
             ORDER BY sewa.kode_sewa DESC"
        );

        $stmt->bind_param("ss", $email, $kode_sewa);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    }

    // Menyimpan Data Pembayaran
    public function simpanPembayaran($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO bayar
            (kode_bayar, tgl_wkt_byr, ft_byr, mtode_byr,
             jns_byr, nominal, sttus_byr, tgl_wkt_ver, kode_sewa)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $tgl_wkt_ver = $data['tgl_wkt_ver'] ?? null;

        $stmt->bind_param(
            "sssssdsss",
            $data['kode_bayar'],
            $data['tgl_wkt_byr'],
            $data['ft_byr'],
            $data['mtode_byr'],
            $data['jns_byr'],
            $data['nominal'],
            $data['sttus_byr'],
            $tgl_wkt_ver,
            $data['kode_sewa']
        );

        $hasil = $stmt->execute();

        $stmt->close();

        return $hasil;
    }

    // Mengambil Data untuk Cetak Kwitansi
    public function cetakKwitansi($kode_bayar)
    {
        $stmt = $this->db->prepare(
            "SELECT
                bayar.kode_bayar,
                bayar.tgl_wkt_byr,
                bayar.jns_byr,
                bayar.mtode_byr,
                bayar.nominal,
                bayar.sttus_byr,
                sewa.kode_sewa,
                penyewa.nm_lngkp070 AS nm_lngkp,
                penyewa.no_hp070 AS no_hp,
                mobil.no_plat,
                mobil.nm_mobil,
                mobil.transmisi
             FROM bayar
             INNER JOIN sewa
                ON bayar.kode_sewa = sewa.kode_sewa
             INNER JOIN penyewa
                ON sewa.user_plg = penyewa.user_plg070
             INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
             INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
             WHERE bayar.kode_bayar = ?
             ORDER BY mobil.nm_mobil ASC"
        );

        $stmt->bind_param("s", $kode_bayar);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    }

    // Function Verifikasi Pembayaran
    public function ver_bayar($kode_bayar)
    {
        // Memulai transaksi database
        $this->db->begin_transaction();

        // Mengambil informasi pembayaran
        $sql = "SELECT kode_sewa, jns_byr
                FROM bayar
                WHERE kode_bayar = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            $this->db->rollback();
            return false;
        }

        $stmt->bind_param("s", $kode_bayar);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        // Memastikan data pembayaran ditemukan
        if (!$data) {
            $this->db->rollback();
            return false;
        }

        // Mengubah status pembayaran menjadi Lunas
        $sql = "UPDATE bayar
                SET sttus_byr = 'Lunas',
                    tgl_wkt_ver = NOW()
                WHERE kode_bayar = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            $this->db->rollback();
            return false;
        }

        $stmt->bind_param("s", $kode_bayar);

        $hasil = $stmt->execute();

        $stmt->close();

        if (!$hasil) {
            $this->db->rollback();
            return false;
        }

        // Jika jenis pembayaran adalah Pelunasan,
        // ubah status penyewaan menjadi Lunas
        if ($data['jns_byr'] == 'Pelunasan') {

            $sql = "UPDATE sewa
                    SET status_sewa = 'Lunas'
                    WHERE kode_sewa = ?";

            $stmt = $this->db->prepare($sql);

            if (!$stmt) {
                $this->db->rollback();
                return false;
            }

            $stmt->bind_param("s", $data['kode_sewa']);

            $hasil = $stmt->execute();

            $stmt->close();

            if (!$hasil) {
                $this->db->rollback();
                return false;
            }
        }

        // Menyimpan seluruh perubahan
        $this->db->commit();

        return true;
    }
}
