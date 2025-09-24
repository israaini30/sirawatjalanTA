<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cresep extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mresep' );

    }
    //CRUD RESEP

    function index() {
        $data['resep'] = $this->Mresep->getResep();
        $this->load->view( 'apoteker/v_header' );
        $this->load->view( 'apoteker/Vresep/index', $data );
        $this->load->view( 'apoteker/v_footer' );
    }

    function tambah() {
        $data['pemeriksaan'] = $this->Mresep->getPemeriksaan();

        $this->load->view( 'apoteker/v_header' );
        $this->load->view( 'apoteker/Vresep/tambah', $data );
        $this->load->view( 'apoteker/v_footer' );
    }

    function edit( $id ) {
        $data['pemeriksaan'] = $this->Mresep->getPemeriksaan();
        $data['resep'] = $this->Mresep->getId( $id )->result();
        $this->load->view( 'apoteker/v_header' );
        $this->load->view( 'apoteker/Vresep/edit', $data );
        $this->load->view( 'apoteker/v_footer' );

    }

    function update() {
        // update data ke database
        $this->Mresep->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data obat
        redirect( base_url().'Apoteker/Cresep' );
    }

    function tambah_aksi() {

        //untuk insert data ke database
        $this->Mresep->insert();

        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );

        redirect( base_url().'Apoteker/Cresep' );

    }

    function hapus( $id ) {
        $where = array(
            'id_resep' => $id
        );

        // menghapus data resep dari database sesuai id
        $this->Mresep->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        //$this->session->set_flashdata( 'flash', 'Data berhasil dihapus' );

        // mengalihkan halaman ke halaman data resep
        redirect( base_url().'Apoteker/Cresep' );
    }

    //END CRUD RESEP

}