<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cpendaftaranview extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mpendaftaran' );

    }
    //Melihat List PENDAFTARAN

    function index() {
        $data['pendaftaran'] = $this->Mpendaftaran->getPendaftaran();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/pendaftaran/v_pendaftaran', $data );
        $this->load->view( 'petugas/v_footer' );
    }
    //Selesai pendaftaran

}