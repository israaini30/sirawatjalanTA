<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cdiagnosa extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mdiagnosa' );

    }
    //CRUD DIAGNOSA

    function index() {
        $data['diagnosa'] = $this->Mdiagnosa->getDiagnosa();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vdiagnosa/index', $data );
        $this->load->view( 'petugas/v_footer' );

    }

    function tambah() {
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vdiagnosa/tambah' );
        $this->load->view( 'petugas/v_footer' );
    }

    function tambah_aksi() {

        //insert data ke database
        $this->Mdiagnosa->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        //kembali ke hallaman list data
        redirect( base_url().'Petugas/Cdiagnosa' );
    }

    function edit( $id ) {
        $data['diagnosa'] = $this->Mdiagnosa->getId( $id )->result();

        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vdiagnosa/edit', $data );
        $this->load->view( 'petugas/v_footer' );

    }

    function update() {

        //update data ke dalam database
        $this->Mdiagnosa->update();
        //kembali ke list
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );
        redirect( base_url().'Petugas/Cdiagnosa' );

    }

    function hapus( $id ) {
        $this->Mdiagnosa->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Petugas/Cdiagnosa' );

    }

    //END CRUD DIAGNOSA

}