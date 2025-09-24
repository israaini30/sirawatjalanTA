<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cjadwal extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mjadwal' );

    }
    //CRUD JADWAL

    function index() {
        $data['jadwal'] = $this->Mjadwal->getJadwal();

        //$data['jadwal'] = $this->db->query( 'select * from jadwal,dokter where jadwal.id_dokter=nip order by id_jadwal desc' )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vjadwal/index', $data );
        $this->load->view( 'admin/v_footer' );

    }

    function tambah() {
        // mengambil data dokter dari database
        $data['dokter'] = $this->Mjadwal->getDokter();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vjadwal/tambah', $data );
        $this->load->view( 'admin/v_footer' );

    }

    function tambah_aksi() {

        // insert data ke database
        $this->Mjadwal->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        // mengalihkan halaman ke halaman data jadwal
        redirect( base_url().'Admin/Cjadwal' );

    }

    function edit( $id ) {
        $data['dokter'] = $this->Mjadwal->getDokter();
        // mengambil data dari database sesuai id
        $data['jadwal'] = $this->Mjadwal->getId( $id )->result();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vjadwal/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {

        // update data ke database
        $this->Mjadwal->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data anggota
        redirect( base_url().'Admin/Cjadwal' );
    }

    function hapus( $id ) {
        // menghapus data jadwal dari database sesuai id
        $this->Mjadwal->delete( $id );

        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );

        // mengalihkan halaman ke halaman data dokter
        redirect( base_url().'Admin/Cjadwal' );
    }
    //END CRUD JADWAL

}