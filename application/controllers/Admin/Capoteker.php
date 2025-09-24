<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Capoteker extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mapoteker' );

    }
    //CRUD APOTEKER

    function index() {
        $data['apoteker'] = $this->Mapoteker->getApoteker();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vapoteker/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vapoteker/tambah' );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah_aksi() {

        $this->Mapoteker->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Admin/Capoteker' );
    }

    function edit( $id ) {
        $data['apoteker'] = $this->Mapoteker->getId( $id )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vapoteker/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {
        $this->Mapoteker->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data apoteker
        redirect( base_url().'Admin/Capoteker' );
    }

    function hapus( $id ) {
        $this->Mapoteker->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Admin/Capoteker' );

    }

    //END APOTEKER

}