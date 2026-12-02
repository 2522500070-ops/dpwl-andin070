<?php
class Transaksi_C extends Controller
{
    // Menampilkan daftar transaksi sewa
    public function index()
    {
        $email = $this->session->userdata('emailuser');

        $info['nm_user'] = $email
            ? explode('@', $email)[0]
            : 'Admin';

        $model = $this->load->model('m_transaksi/Transaksi_M');
        $dt['dtsewa'] = $model->dataSewa();

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_transaksi/datasewaview', $dt);
        $this->load->view('layout/footer');
    }

    // Memverifikasi transaksi sewa
    public function verifikasi()
    {
        $kode_sewa = trim(
            $this->load->post('kode_sewa')
        );

        if ($kode_sewa === '') {
            $this->pesanKembali(
                'Kode sewa tidak ditemukan!'
            );
            return;
        }

        $model = $this->load->model('m_transaksi/Transaksi_M');

        if ($model->verifikasi($kode_sewa)) {
            redirect('Transaksi_C/index');
        } else {
            $this->pesanKembali(
                'Transaksi gagal diverifikasi!'
            );
        }
    }

    // Membatalkan verifikasi transaksi sewa
    public function batalverifikasi()
    {
        $kode_sewa = trim(
            $this->load->post('kode_sewa')
        );

        if ($kode_sewa === '') {
            $this->pesanKembali(
                'Kode sewa tidak ditemukan!'
            );
            return;
        }

        $model = $this->load->model('m_transaksi/Transaksi_M');

        if ($model->batalVerifikasi($kode_sewa)) {
            redirect('Transaksi_C/index');
        } else {
            $this->pesanKembali(
                'Verifikasi transaksi gagal dibatalkan!'
            );
        }
    }

    // Menampilkan pesan peringatan
    private function pesanKembali($pesan)
    {
        echo '<script>
            alert(' . json_encode($pesan) . ');
            history.back();
        </script>';
    }
}
