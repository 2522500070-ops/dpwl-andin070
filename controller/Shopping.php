<?php
class Shopping extends Controller
{
    public function index()
    {
        $cekdata = $this->load->model('m_master/Mobil_M');

        // Data mobil yang tersedia untuk contentshop
        $dt['dtmobil'] = $cekdata->datamobil();

        // Semua data mobil untuk slidershop
        $dt['dtslider'] = $cekdata->datamobilSemua();

        $dt['EmPlg'] = $this->session->userdata('EmailPlg');
        $dt['NmPlg'] = $this->session->userdata('NmPlg');
        $dt['psn'] = $this->session->set_flashdata('pesan');

        // Cari data keranjang
        $cekdata = $this->load->model('m_shop/Sewa_M');
        $dt['dtkeranjang'] = $cekdata->DataKeranjang(
            $this->session->userdata('EmailPlg')
        );

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('layoutshop/slidershop', $dt);
        $this->load->view('layoutshop/contentshop', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function detail($no_plat)
    {
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $cekdata->detailmobil($no_plat);

        $dt['EmPlg'] = $this->session->userdata('EmailPlg');
        $dt['NmPlg'] = $this->session->userdata('NmPlg');

        // Cari data keranjang
        $cekdata = $this->load->model('m_shop/Sewa_M');
        $dt['dtkeranjang'] = $cekdata->DataKeranjang(
            $this->session->userdata('EmailPlg')
        );

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/detail_mobil_view', $dt);
        $this->load->view('layoutshop/footershop');
    }
}
