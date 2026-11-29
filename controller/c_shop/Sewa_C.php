<?php
class Sewa_C extends Controller
{
    public function simpan($no_plat)
    {
        // Ambil email pelanggan dari session
        $email = $this->session->userdata('EmailPlg');

        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $sewa = $this->load->model('m_shop/Sewa_M');

        // Cek transaksi Keranjang
        $kode = $sewa->CekTransaksi($email);

        if (!$kode) {
            $kode = $sewa->buat_kode_sewa();

            // HEADER: Tabel sewa
            $data_sewa = [
                'kode_sewa'   => $kode,
                'tgl_mulai'   => date('Y-m-d'),
                'tgl_selesai' => date('Y-m-d'),
                'status_sewa' => 'Keranjang',
                'user_plg'    => $email
            ];

            $hasil = $sewa->simpan($data_sewa);

            if ($hasil === false) {
                echo "<script>
                    alert('Gagal menyimpan data penyewaan!');
                    window.history.back();
                </script>";
                exit;
            }
        }

        // Cek keberadaan data mobil
        $cekdata = $sewa->CekDataPilih($kode, $no_plat);

        if (!$cekdata) {
            // Data detail
            $hrgmobil = $this->load->model('m_master/Mobil_M');
            $ambilhrg = $hrgmobil->detailmobil($no_plat);

            $data_pilih = [
                'kode_sewa' => $kode,
                'no_plat'   => $no_plat,
                'hrg_sewa'  => $ambilhrg['hrg_hari'],
                'n_hari'    => 0
            ];

            $dtpilih = $sewa->simpandetail($data_pilih);
        } else {
            echo "<script>
                alert('Mobil Sudah dipilih..!');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
            exit;
        }

        if ($dtpilih !== false) {
            echo "<script>
                alert('Mobil berhasil dimasukkan ke keranjang!');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Gagal menyimpan data penyewaan!');
                window.history.back();
            </script>";
            exit;
        }
    }

    // Menampilkan halaman keranjang
    public function keranjang()
    {
        // Ambil email pelanggan dari session
        $email = $this->session->userdata('EmailPlg');

        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
            exit;
        }

        // Ambil data keranjang
        $sewa = $this->load->model('m_shop/Sewa_M');
        $dt['datakeranjang'] = $sewa->DataIsiKeranjang($email);

        // Ambil jumlah data keranjang
        $dt['dtkeranjang'] = $sewa->DataKeranjang($email);

        // Ambil pesan
        $dt['pesan'] = $this->session->set_flashdata('pesan');

        // Tampilkan halaman keranjang
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/keranjang_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    // Function hapus detail mobil dari keranjang
    public function hapus($parameter)
    {
        $data = explode('|', $parameter);
        $no_plat = $data[0];
        $kode_sewa = $data[1];

        $mobil = $this->load->model('m_shop/Sewa_M');
        $hapus = $mobil->HapusDtKeranjang($no_plat, $kode_sewa);

        if ($hapus) {
            echo "<script>alert('Data mobil dikeranjang berhasil dihapus!');
            window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        } else {
            echo "<script>alert('Data mobil dikeranjang gagal dihapus!');window.history.back();</script>";
        }
    }

    // Function Update Keranjang
    public function updatekeranjang()
    {
        $kode_sewa   = $_POST['kode_sewa'] ?? '';
        $tgl_mulai   = $_POST['tgl_mulai'] ?? '';
        $tgl_selesai = $_POST['tgl_selesai'] ?? '';
        $wkt_ambil   = $_POST['wkt_ambil'] ?? '';

        // Validasi format tanggal
        $mulai = DateTime::createFromFormat('Y-m-d', $tgl_mulai);
        $selesai = DateTime::createFromFormat('Y-m-d', $tgl_selesai);

        // Hitung lama sewa berdasarkan selisih tanggal
        $n_hari = $mulai->diff($selesai)->days;

        // Jika tanggal sama, dianggap menyewa minimal 1 hari
        if ($n_hari < 1) {
            $n_hari = 1;
        }

        // Ubah format datetime-local menjadi format MySQL
        $wkt_ambil = str_replace('T', ' ', $wkt_ambil);

        $model = $this->load->model('m_shop/Sewa_M');

        $data = [
            'kode_sewa'   => $kode_sewa,
            'tgl_mulai'   => $tgl_mulai,
            'tgl_selesai' => $tgl_selesai,
            'wkt_ambil'   => $wkt_ambil,
            'n_hari'      => $n_hari
        ];

        $hasil = $model->updatekeranjang($data);

        if ($hasil) {
            $this->session->set_flashdata('pesan', 'Keranjang berhasil diperbarui...');
        } else {
            $this->session->set_flashdata('pesan', 'Keranjang gagal diperbarui...');
        }

        redirect('Sewa_C/keranjang');
    }

    // Function Checkout
    public function checkout($kode_sewa = null)
    {
        // Ambil email pelanggan dari session
        $email = $this->session->userdata('EmailPlg');

        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
            exit;
        }

        // Ambil data keranjang
        $sewa = $this->load->model('m_shop/Sewa_M');

        // Ambil kode transaksi jika tidak dikirim melalui URL
        if (!$kode_sewa) {
            $kode_sewa = $sewa->CekTransaksi($email);
        }

        // Ambil data keranjang
        $dt['datakeranjang'] = $sewa->DataIsiKeranjang($email);

        // Ambil jumlah data keranjang untuk headershop
        $dt['dtkeranjang'] = $sewa->DataKeranjang($email);

        // Pastikan kode transaksi tersedia
        if (!$kode_sewa) {
            echo "<script>
                alert('Keranjang masih kosong!');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
            exit;
        }

        // Pastikan kode transaksi sesuai dengan keranjang
        if (empty($dt['datakeranjang']) ||
            $dt['datakeranjang'][0]['kode_sewa'] != $kode_sewa) {
            echo "<script>
                alert('Data transaksi tidak ditemukan!');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
            exit;
        }

        // Ambil data checkout
        $dt['dtcheckout'] = $sewa->datacheckout($kode_sewa);

        // Pastikan data checkout tersedia
        if (empty($dt['dtcheckout'])) {
            echo "<script>
                alert('Data checkout tidak ditemukan!');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
            exit;
        }

        // Ambil informasi transaksi
        $dt['kode_sewa'] = $kode_sewa;
        $dt['tgl_mulai'] = $dt['dtcheckout'][0]['tgl_mulai'];
        $dt['tgl_selesai'] = $dt['dtcheckout'][0]['tgl_selesai'];
        $dt['wkt_ambil'] = $dt['dtcheckout'][0]['wkt_ambil'];

        // Hitung total pembayaran
        $dt['total_sewa'] = 0;

        foreach ($dt['dtcheckout'] as $m) {
            $dt['total_sewa'] += $m['hrg_sewa'] * $m['n_hari'];
        }

        // Hitung DP 30% dan sisa pembayaran
        $dt['dp'] = $dt['total_sewa'] * 0.30;
        $dt['sisa'] = $dt['total_sewa'] - $dt['dp'];

        // Tampilkan halaman checkout
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/checkout_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    // Function Ajukan Transaksi
    public function ajukantransaksi($kode_sewa = null)
    {
        // Ambil kode transaksi dari form jika tidak dikirim melalui URL
        if (!$kode_sewa) {
            $kode_sewa = $_POST['kode_sewa'] ?? '';
        }

        $model = $this->load->model('m_shop/Sewa_M');
        $hasil = $model->ajukantransaksi($kode_sewa);

        if ($hasil) {
            echo "<script>
                alert('Transaksi berhasil diajukan. Silakan lanjutkan pembayaran DP 30% dari total Pembayaran...');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
        } else {
            echo "<script>
                alert('Pengajuan transaksi gagal!');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        }
    }
}
