<?php
class Bayar_C extends Controller
{
    public function daftarPembayaran()
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $cekdata = $this->load->model('m_shop/sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');

        $dt['dtsewa'] = $sewa->daftarPembayaran($email);
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/daftarbayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function pembayaran($kode_sewa)
    {
        // Cek login pelanggan
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $cekdata = $this->load->model('m_shop/sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');

        // Mengecek status penyewaan dan ketersediaan mobil
        $cek = $sewa->cekKelayakanDP($email, $kode_sewa);

        if (empty($cek)) {
            echo "<script>
                alert('Data penyewaan tidak ditemukan!');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
            exit;
        }

        // Memastikan status sewa sudah dapat melakukan pembayaran DP
        if (!in_array($cek['status_sewa'], ['Verifikasi', 'Diajukan'])) {
            echo "<script>
                alert('Transaksi ini belum dapat melakukan pembayaran DP!');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
            exit;
        }

        // Memastikan mobil belum disewa pelanggan lain
        if (!empty($cek['mobil_tidak_tersedia'])) {
            echo "<script>
                alert('Mobil sudah disewa oleh pelanggan lain dan tidak dapat dibayar!');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
            exit;
        }

        $dt['kdbyr'] = $sewa->buat_kode_bayar();

        // Mengambil data pembayaran berdasarkan kode sewa yang dipilih
        $dt['dtbayar'] = $sewa->databyr($email, $kode_sewa);

        // Memastikan data pembayaran ditemukan
        if (empty($dt['dtbayar'])) {
            echo "<script>
                alert('Data penyewaan tidak ditemukan!');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
            exit;
        }

        $total = 0;
        foreach ($dt['dtbayar'] as $row) {
            $total = $total + ($row['hrg_sewa'] * $row['n_hari']);
        }

        $dt['total_sewa'] = $total;
        $dt['dp'] = $total * (30 / 100);
        $dt['sisa'] = $total - $dt['dp'];

        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/bayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }
}
