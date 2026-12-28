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

    // Menampilkan halaman pembayaran pelunasan
    public function pelunasan($kode_sewa)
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

        // Mengecek kelayakan transaksi
        $cek = $sewa->cekKelayakanDP($email, $kode_sewa);

        if (empty($cek)) {
            echo "<script>
                alert('Data penyewaan tidak ditemukan!');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
            exit;
        }

        // Memastikan status sewa sudah DP
        if ($cek['status_sewa'] != 'DP') {
            echo "<script>
                alert('Transaksi ini belum dapat melakukan pelunasan!');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
            exit;
        }

        $dt['kdbyr'] = $sewa->buat_kode_bayar();

        // Mengambil data pembayaran berdasarkan kode sewa yang dipilih
        $dt['dtbayar'] = $sewa->databyr($email, $kode_sewa);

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
        $this->load->view('v_master_shop/bayarlunas_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    // Menyimpan bukti pembayaran pelunasan
    public function simpanlunas($kode_sewa)
    {
        $user = $this->session->userdata('EmailPlg');
        if (!$user) {
            echo "<script>alert('Silakan login terlebih dahulu'); 
            window.location.href='" . base_url('Login_C') . "';</script>";
            return;
        }

        $sewa = $this->load->model('m_shop/Bayar_M');
        $file = $_FILES['ft_byr'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('File harus JPG, JPEG, atau PNG'); 
            window.history.back();</script>";
            return;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file maksimal 2 MB'); 
            window.history.back();</script>";
            return;
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png'])) {
            echo "<script>alert('File yang diunggah bukan gambar yang valid'); 
            window.history.back();</script>";
            return;
        }

        $nama_file = 'BYR_' . uniqid() . '.' . $ext;
        $folder = 'upload/pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $folder . $nama_file)) {
            echo "<script>alert('Gagal mengunggah bukti pembayaran'); 
            window.history.back();</script>";
            return;
        }

        $sisa = str_replace(['Rp', ' ', '.'], '', $_POST['nominal']);

        $data = [
            'kode_bayar'  => $sewa->buat_kode_bayar(),
            'tgl_wkt_byr' => date('Y-m-d H:i:s'),
            'ft_byr'      => $nama_file,
            'mtode_byr'   => 'Transfer Bank',
            'jns_byr'     => 'Pelunasan',
            'nominal'     => $sisa,
            'sttus_byr'   => 'Menunggu Verifikasi',
            'tgl_wkt_ver' => null,
            'kode_sewa'   => $kode_sewa
        ];

        if ($sewa->simpanPembayaran($data)) {
            echo "<script>alert('Bukti pembayaran berhasil dikirim'); 
            window.location.href='" . base_url('Bayar_C/daftarPembayaran') . "';</script>";
        } else {
            unlink($folder . $nama_file);
            echo "<script>alert('Gagal menyimpan pembayaran');window.history.back();</script>";
        }
    }

    // Function Verifikasi Pembayaran
    public function verifikasi_bayar($kode_bayar)
    {
        $sewa = $this->load->model('m_shop/Bayar_M');
        $hasil = $sewa->ver_bayar($kode_bayar);

        if ($hasil) {
            echo "<script>
                alert('Status transaksi berhasil diperbarui!');
                window.location.href = '" . base_url('Sewa_C/data_bayar') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal memperbarui status transaksi!');
                window.location.href = '" . base_url('Sewa_C/data_bayar') . "';
            </script>";
        }

        exit;
    }

    // Menampilkan Bukti Pembayaran untuk Cetak Kwitansi
    public function cetak_kwitansi($kode_bayar)
    {
        $sewa = $this->load->model('m_shop/Bayar_M');

        // Mengambil data pembayaran berdasarkan kode pembayaran
        $dt['dtkwitansi'] = $sewa->cetakKwitansi($kode_bayar);

        // Memastikan data pembayaran ditemukan
        if (empty($dt['dtkwitansi'])) {
            echo "<script>
                alert('Data pembayaran tidak ditemukan!');
                window.history.back();
            </script>";
            exit;
        }

        // Memastikan pembayaran sudah lunas
        if ($dt['dtkwitansi'][0]['sttus_byr'] != 'Lunas') {
            echo "<script>
                alert('Pembayaran belum diverifikasi!');
                window.history.back();
            </script>";
            exit;
        }

        // Menampilkan halaman bukti pembayaran
        $this->load->view('v_master_shop/kwitansi_view', $dt);
    }
}
