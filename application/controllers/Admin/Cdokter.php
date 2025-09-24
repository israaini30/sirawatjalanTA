<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cdokter extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mdokter' );

    }
    //CRUD DOKTER

    function index() {
        $data['dokter'] = $this->Mdokter->getDokter();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vdokter/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vdokter/tambah' );
        $this->load->view( 'admin/v_footer' );

    }

    function tambah_aksi() {

        $this->Mdokter->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Admin/Cdokter' );

    }

    function edit( $id ) {
        $data['dokter'] = $this->Mdokter->getId( $id )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vdokter/edit', $data );
        $this->load->view( 'admin/v_footer' );

    }

    function update() {

        // update data ke database
        $this->Mdokter->update();

        // mengalihkan halaman ke halaman data dokter
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );
        redirect( base_url().'Admin/Cdokter' );
    }

    function hapus( $id ) {
        // menghapus data dokter dari database sesuai id
        $this->Mdokter->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );

        // mengalihkan halaman ke halaman data dokter
        redirect( base_url().'Admin/Cdokter' );
    }

    //END CRUD DOKTER

}