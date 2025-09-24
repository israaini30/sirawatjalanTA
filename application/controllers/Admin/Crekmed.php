<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Crekmed extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mrekmed' );

    }
    //CRUD POLI

    function index() {

        $data['rekmed'] = $this->Mrekmed->getRekmed();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vrekmed/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vrekmed/tambah' );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah_aksi() {

        $this->Mrekmed->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Admin/Crekmed' );
    }

    function edit( $id ) {
        $data['rekmed'] = $this->Mrekmed->getId( $id )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vrekmed/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {

        // update data ke database
        $this->Mrekmed->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data rekmed
        redirect( base_url().'Admin/Crekmed' );
    }

    function hapus( $id ) {
        $this->Mrekmed->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Admin/Crekmed' );
    }
    //End CRUD Rekam medis

}