<?php
class Mobil_M extends Model
{
    // Menampilkan semua data mobil yang tersedia
    public function datamobil()
    {
        $sql = $this->db->prepare(
            "SELECT * FROM mobil
             WHERE status_unit = 'Tersedia'"
        );

        $sql->execute();

        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Menampilkan semua data mobil untuk Slider
    public function datamobilSemua()
    {
        $sql = $this->db->prepare(
            "SELECT * FROM mobil"
        );

        $sql->execute();

        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Mengecek nomor plat
    public function cekplat($no_plat)
    {
        $sql = $this->db->prepare(
            "SELECT no_plat FROM mobil WHERE no_plat = ?"
        );

        $sql->bind_param("s", $no_plat);
        $sql->execute();

        return $sql->get_result()->num_rows > 0;
    }

    // Menyimpan data mobil baru
    public function simpan($data)
    {
        $sql = $this->db->prepare(
            "INSERT INTO mobil
            (no_plat, nm_mobil, nkursi, nbagasi, jns_mobil,
             transmisi, thn_buat, ft_depan, ft_blkg,
             ft_interior, hrg_hari, cttn_unit, status_unit)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $sql->bind_param(
            "ssiississsdss",
            $data['no_plat'],
            $data['nm_mobil'],
            $data['nkursi'],
            $data['nbagasi'],
            $data['jns_mobil'],
            $data['transmisi'],
            $data['thn_buat'],
            $data['ft_depan'],
            $data['ft_blkg'],
            $data['ft_interior'],
            $data['hrg_hari'],
            $data['cttn_unit'],
            $data['status_unit']
        );

        return $sql->execute();
    }

    // Mengambil detail data mobil berdasarkan nomor plat
    public function detailmobil($no_plat)
    {
        $sql = $this->db->prepare(
            "SELECT * FROM mobil WHERE no_plat = ?"
        );

        $sql->bind_param("s", $no_plat);
        $sql->execute();

        return $sql->get_result()->fetch_assoc();
    }

    // Mengambil satu data mobil
    public function ambilmobil($no_plat)
    {
        $sql = $this->db->prepare(
            "SELECT * FROM mobil WHERE no_plat = ?"
        );

        $sql->bind_param("s", $no_plat);
        $sql->execute();

        return $sql->get_result()->fetch_assoc();
    }

    // Memperbarui data mobil
    public function update($data, $no_plat_lama)
    {
        $sql = $this->db->prepare(
            "UPDATE mobil SET
                no_plat = ?,
                nm_mobil = ?,
                nkursi = ?,
                nbagasi = ?,
                jns_mobil = ?,
                transmisi = ?,
                thn_buat = ?,
                ft_depan = ?,
                ft_blkg = ?,
                ft_interior = ?,
                hrg_hari = ?,
                cttn_unit = ?,
                status_unit = ?
             WHERE no_plat = ?"
        );

        $sql->bind_param(
            "ssiississsdsss",
            $data['no_plat'],
            $data['nm_mobil'],
            $data['nkursi'],
            $data['nbagasi'],
            $data['jns_mobil'],
            $data['transmisi'],
            $data['thn_buat'],
            $data['ft_depan'],
            $data['ft_blkg'],
            $data['ft_interior'],
            $data['hrg_hari'],
            $data['cttn_unit'],
            $data['status_unit'],
            $no_plat_lama
        );

        return $sql->execute();
    }

    // Fungsi memperbarui data mobil sesuai materi PPT
    public function UpdateMobil($data, $no_plat_lama)
    {
        return $this->update($data, $no_plat_lama);
    }

    // Menghapus data mobil
    public function hapus($no_plat)
    {
        $sql = $this->db->prepare(
            "DELETE FROM mobil WHERE no_plat = ?"
        );

        $sql->bind_param("s", $no_plat);

        return $sql->execute();
    }

    // Fungsi menghapus data mobil sesuai materi PPT
    public function HapusDtMobil($no_plat)
    {
        return $this->hapus($no_plat);
    }

    // Mengubah status mobil berdasarkan kode sewa
    public function ubahStatusMobil($kode_sewa, $status)
    {
        $sql = $this->db->prepare(
            "UPDATE mobil
             INNER JOIN pilih
                ON mobil.no_plat = pilih.no_plat
             SET mobil.status_unit = ?
             WHERE pilih.kode_sewa = ?"
        );

        $sql->bind_param("ss", $status, $kode_sewa);

        return $sql->execute();
    }
}
