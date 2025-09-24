<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cpoliklinik extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mpoliklinik' );

    }
    //CRUD POLI

    function index() {

        $data['poliklinik'] = $this->Mpoliklinik->getPoliklinik();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpoliklinik/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpoliklinik/tambah' );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah_aksi() {

        $this->Mpoliklinik->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Admin/Cpoliklinik' );
    }

    function edit( $id ) {
        $data['poliklinik'] = $this->Mpoliklinik->getId( $id )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpoliklinik/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {

        // update data ke database
        $this->Mpoliklinik->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data poliklinik
        redirect( base_url().'Admin/Cpoliklinik' );
    }

    function hapus( $id ) {
        $this->Mpoliklinik->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Admin/Cpoliklinik' );
    }
    //End CRUD POLIKLINIK

}