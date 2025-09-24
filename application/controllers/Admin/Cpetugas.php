<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cpetugas extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mpetugas' );

    }

    function index() {
        $data['petugas'] = $this->Mpetugas->getPetugas();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpetugas/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpetugas/tambah' );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah_aksi() {

        $this->Mpetugas->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Admin/Cpetugas' );
    }

    function edit( $id ) {
        $data['petugas'] = $this->Mpetugas->getId( $id )->result();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpetugas/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {
        $this->Mpetugas->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data petugas
        redirect( base_url().'Admin/Cpetugas' );
    }

    function petugas_hapus( $id ) {
        $this->Mpetugas->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Admin/Cpetugas' );

    }
}