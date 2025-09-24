<?php
defined( 'BASEPATH' ) OR exit ( 'no direct script access allowed' );

class CHome extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model( 'Mlogin' );

        //cek status apakah sama dengan login
        if ( $this->session->userdata( 'status' ) != 'kepala_login' ) {
            redirect( base_url().'CLogin?alert=belum_login' );
        }
    }

    function index() {
        $this->load->view( 'kepala/v_header' );
        $this->load->view( 'kepala/v_index' );
        $this->load->view( 'kepala/v_footer' );
    }

    function logout() {
        $this->session->sess_destroy();
        redirect( base_url().'CLogin/?alert=logout' );
    }

    function ganti_password() {
        $this->load->view( 'kepala/v_header' );
        $this->load->view( 'kepala/v_ganti_password' );
        $this->load->view( 'kepala/v_footer' );
    }

    function ganti_password_aksi() {
        $baru = $this->input->post( 'password_baru' );
        $ulang = $this->input->post( 'password_ulang' );

        $this->form_validation->set_rules( 'password_baru', 'password baru', 'required|matches[password_ulang]' );
        $this->form_validation->set_rules( 'password_ulang', 'Ulangi Password', 'required' );

        if ( $this->form_validation->run() != false ) {
            $id = $this->session->userdata( 'id' );
            $where = array( 'id'=>$id );
            $data = array( 'password' => md5( $baru ) );
            $this->Mlogin->update_data( $where, $data, 'kepala' );
            redirect( base_url().'kepala/CHome/ganti_password/?alert=sukses' );
        } else {
            $this->load->view( 'kepala/v_header' );
            $this->load->view( 'kepala/v_ganti_password' );
            $this->load->view( 'kepala/v_footer' );
        }
    }

    //END CRUD PASIEN

}