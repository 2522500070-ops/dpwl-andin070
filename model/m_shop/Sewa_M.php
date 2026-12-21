<?php
class Sewa_M extends Model
{
    // Membuat kode sewa otomatis
    public function buat_kode_sewa()
    {
        $sql = $this->db->prepare(
            "SELECT MAX(CAST(SUBSTRING(kode_sewa, 3) AS UNSIGNED)) AS nomor
             FROM sewa"
        );

        $sql->execute();
        $hasil = $sql->get_result()->fetch_assoc();

        $nomor = ($hasil['nomor'] !== null)
            ? (int) $hasil['nomor'] + 1
            : 1;

        return 'SW' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    // Simpan header
    public function simpan($data_sewa)
    {
        // Simpan HEADER ke tabel sewa
        $sql = $this->db->prepare(
            "INSERT INTO sewa
            (kode_sewa, tgl_mulai, tgl_selesai, status_sewa, user_plg)
            VALUES (?, ?, ?, ?, ?)"
        );

        $sql->bind_param(
            "sssss",
            $data_sewa['kode_sewa'],
            $data_sewa['tgl_mulai'],
            $data_sewa['tgl_selesai'],
            $data_sewa['status_sewa'],
            $data_sewa['user_plg']
        );

        if ($sql->execute()) {
            return $data_sewa['kode_sewa'];
        } else {
            return false;
        }
    }

    // Simpan Detail
    public function simpandetail($data_pilih)
    {
        // Simpan DETAIL ke tabel pilih
        $sql = $this->db->prepare(
            "INSERT INTO pilih
            (kode_sewa, no_plat, hrg_sewa, n_hari)
            VALUES (?, ?, ?, ?)"
        );

        $sql->bind_param(
            "ssdi",
            $data_pilih['kode_sewa'],
            $data_pilih['no_plat'],
            $data_pilih['hrg_sewa'],
            $data_pilih['n_hari']
        );

        if ($sql->execute()) {
            return $data_pilih['kode_sewa'];
        } else {
            return false;
        }
    }

    // Cek Transaksi
    public function CekTransaksi($email)
    {
        $sql = $this->db->prepare(
            "SELECT * FROM sewa
             WHERE user_plg = ? AND status_sewa = 'Keranjang'"
        );

        $sql->bind_param("s", $email);
        $sql->execute();

        $hasil = $sql->get_result();
        $data = $hasil->fetch_assoc();

        return $data ? $data['kode_sewa'] : false;
    }

    // Cek Data Pilih
    public function CekDataPilih($kode, $no_plat)
    {
        $sql = $this->db->prepare(
            "SELECT * FROM pilih
             WHERE kode_sewa = ? AND no_plat = ?"
        );

        $sql->bind_param("ss", $kode, $no_plat);
        $sql->execute();

        $hasil = $sql->get_result();
        $data = $hasil->fetch_assoc();

        return $data ? $data['kode_sewa'] : false;
    }

    // Data Keranjang
    public function DataKeranjang($email)
    {
        $sql = $this->db->prepare(
            "SELECT sewa.kode_sewa, COUNT(pilih.no_plat) AS jumlah
             FROM sewa
             INNER JOIN pilih ON sewa.kode_sewa = pilih.kode_sewa
             WHERE sewa.user_plg = ?
             AND sewa.status_sewa = 'Keranjang'
             GROUP BY sewa.kode_sewa"
        );

        $sql->bind_param("s", $email);
        $sql->execute();

        $hasil = $sql->get_result();
        $data = $hasil->fetch_assoc();

        return $data ? $data['jumlah'] : 0;
    }

    // Menampilkan Isi Keranjang
    public function DataIsiKeranjang($email)
    {
        $sql = $this->db->prepare(
            "SELECT
                sewa.kode_sewa,
                sewa.tgl_mulai,
                sewa.tgl_selesai,
                sewa.wkt_ambil,
                sewa.status_sewa,
                pilih.no_plat,
                pilih.hrg_sewa,
                pilih.n_hari,
                mobil.nm_mobil,
                mobil.ft_depan
             FROM sewa
             INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
             INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
             WHERE sewa.user_plg = ?
             AND sewa.status_sewa = 'Keranjang'"
        );

        $sql->bind_param("s", $email);
        $sql->execute();

        $hasil = $sql->get_result();

        return $hasil->fetch_all(MYSQLI_ASSOC);
    }

    // Function Hapus Detail Keranjang
    public function HapusDtKeranjang($no_plat, $kode_sewa)
    {
        $dtmobil = $this->db->prepare(
            "DELETE FROM pilih WHERE no_plat = ? and kode_sewa=?"
        );

        $dtmobil->bind_param("ss", $no_plat, $kode_sewa);
        $hasil = $dtmobil->execute();
        $dtmobil->close();

        return $hasil;
    }

    // Function Update Keranjang
    public function updatekeranjang($data)
    {
        // Update tabel sewa
        $stmt1 = $this->db->prepare(
            "UPDATE sewa SET tgl_mulai = ?, tgl_selesai = ?, wkt_ambil = ? WHERE kode_sewa = ?"
        );

        $stmt1->bind_param(
            "ssss",
            $data['tgl_mulai'],
            $data['tgl_selesai'],
            $data['wkt_ambil'],
            $data['kode_sewa']
        );

        $stmt1->execute();
        $stmt1->close();

        // Update tabel pilih
        $stmt2 = $this->db->prepare(
            "UPDATE pilih SET n_hari = ? WHERE kode_sewa = ?"
        );

        $stmt2->bind_param(
            "is",
            $data['n_hari'],
            $data['kode_sewa']
        );

        $stmt2->execute();
        $stmt2->close();

        $this->db->commit();
        return true;
    }

    // Menampilkan Data Checkout
    public function datacheckout($kode_sewa)
    {
        $sql = "SELECT
                    s.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.wkt_ambil,
                    p.no_plat,
                    p.hrg_sewa,
                    p.n_hari,
                    m.nm_mobil
                FROM sewa s
                JOIN pilih p ON s.kode_sewa = p.kode_sewa
                JOIN mobil m ON p.no_plat = m.no_plat
                WHERE s.kode_sewa = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $kode_sewa);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    }

    // Function Ajukan Transaksi
    public function ajukantransaksi($kode_sewa)
    {
        $sql = "UPDATE sewa SET status_sewa = 'Diajukan' WHERE kode_sewa = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $kode_sewa);
        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    // Function Update Status Setelah Pembayaran DP
    public function updateStatusDP($kode_sewa)
    {
        $this->db->begin_transaction();

        // Update status penyewaan menjadi DP
        $stmt1 = $this->db->prepare(
            "UPDATE sewa
             SET status_sewa = 'DP'
             WHERE kode_sewa = ?"
        );

        $stmt1->bind_param("s", $kode_sewa);
        $hasil1 = $stmt1->execute();
        $stmt1->close();

        // Update status mobil menjadi Disewa
        $stmt2 = $this->db->prepare(
            "UPDATE mobil
             INNER JOIN pilih
                ON mobil.no_plat = pilih.no_plat
             SET mobil.status_unit = 'Disewa'
             WHERE pilih.kode_sewa = ?"
        );

        $stmt2->bind_param("s", $kode_sewa);
        $hasil2 = $stmt2->execute();
        $stmt2->close();

        if ($hasil1 && $hasil2) {
            $this->db->commit();
            return true;
        } else {
            $this->db->rollback();
            return false;
        }
    }

    // Function Data Bayar
    public function databayar()
    {
        $sql = "SELECT
                    b.kode_bayar,
                    b.tgl_wkt_byr,
                    b.ft_byr,
                    b.mtode_byr,
                    b.jns_byr,
                    b.nominal,
                    b.sttus_byr,
                    b.tgl_wkt_ver,
                    x.kode_sewa,
                    x.tgl_mulai,
                    x.tgl_selesai,
                    x.wkt_ambil,
                    x.status_sewa,
                    p.nm_lngkp070 AS nm_lngkp,
                    p.no_hp070 AS no_hp,
                    GROUP_CONCAT(
                        DISTINCT CONCAT(d.no_plat, ' - ', m.nm_mobil)
                        SEPARATOR '<br>'
                    ) AS daftar_mobil,
                    SUM(d.hrg_sewa * d.n_hari) AS total_sewa,
                    SUM(d.hrg_sewa * d.n_hari) * 0.30 AS dp,
                    SUM(d.hrg_sewa * d.n_hari) * 0.70 AS sisa
                FROM bayar b
                JOIN sewa x
                    ON b.kode_sewa = x.kode_sewa
                JOIN penyewa p
                    ON x.user_plg = p.user_plg070
                JOIN pilih d
                    ON x.kode_sewa = d.kode_sewa
                JOIN mobil m
                    ON d.no_plat = m.no_plat
                GROUP BY
                    b.kode_bayar,
                    b.tgl_wkt_byr,
                    b.ft_byr,
                    b.mtode_byr,
                    b.jns_byr,
                    b.nominal,
                    b.sttus_byr,
                    b.tgl_wkt_ver,
                    x.kode_sewa,
                    x.tgl_mulai,
                    x.tgl_selesai,
                    x.wkt_ambil,
                    x.status_sewa,
                    p.nm_lngkp070,
                    p.no_hp070
                ORDER BY b.kode_bayar DESC";

        $hasil = $this->db->query($sql);

        if ($hasil) {
            return $hasil->fetch_all(MYSQLI_ASSOC);
        }

        return [];
    }
}
