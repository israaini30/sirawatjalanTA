<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cobat extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mobat' );

    }
    //CRUD Obat

    function index() {

        $data['obat'] = $this->Mobat->getObat();
        $this->load->view( 'apoteker/v_header' );
        $this->load->view( 'apoteker/Vobat/index', $data );
        $this->load->view( 'apoteker/v_footer' );
    }

    function tambah() {
        $this->load->view( 'apoteker/v_header' );
        $this->load->view( 'apoteker/Vobat/tambah' );
        $this->load->view( 'apoteker/v_footer' );

    }

    function tambah_aksi() {

        // $this->Mobat->updateStok( ['id_obat'], $stok );
        $this->Mobat->insert();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        //pesan yang tampil setalah berhasil di insert

        redirect( base_url().'Apoteker/Cobat' );

    }

    function edit( $id ) {
        $data['obat'] = $this->Mobat->getId( $id )->result();
        $this->load->view( 'apoteker/v_header' );
        $this->load->view( 'apoteker/Vobat/edit', $data );
        $this->load->view( 'apoteker/v_footer' );

    }

    function update() {
        // update data ke database
        $this->Mobat->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data obat
        redirect( base_url().'Apoteker/Cobat' );
    }

    function hapus( $id ) {

        // menghapus data obat dari database sesuai id
        $this->Mobat->delete( $id );
        //
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );

        // mengalihkan halaman ke halaman data obat
        redirect( base_url().'Apoteker/Cobat' );
    }

}