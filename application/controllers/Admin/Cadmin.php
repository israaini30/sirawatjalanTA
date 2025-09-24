<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cadmin extends CI_Controller {
    function __construct()
 {
        parent ::__construct();
        $this->load->model( 'Madmin' );
    }

    function index() {
        $data['admin'] = $this->Madmin->getAdmin();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vadmin/index', $data );
        $this->load->view( 'admin/v_footer' );

    }

    function tambah() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vadmin/tambah' );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah_aksi() {
        $this->Madmin->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Admin/Cadmin' );

    }

    function edit( $id ) {
        $data['admin'] = $this->Madmin->getId( $id )->result();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vadmin/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {
        $this->Madmin->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data admiin
        redirect( base_url().'Admin/Cadmin' );
    }

    function admin_hapus( $id ) {
        $this->Madmin->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Admin/Cadmin' );

    }
}