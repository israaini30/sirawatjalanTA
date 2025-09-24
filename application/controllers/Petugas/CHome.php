<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class CHome extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model( 'Mlogin' );

        // cek session yang login, jika session status tidak sama dengan session petugas_login, maka halaman akan di alihkan kembali ke halaman login.
        if ( $this->session->userdata( 'status' ) != 'petugas_login' ) {
            redirect( base_url().'CLogin?alert=belum_login' );
        }
    }

    public function keluar() {
        $this->session->sess_destroy();
        redirect( 'CLogin?alert=logout' );

    }

    function index() {
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/v_index' );
        $this->load->view( 'petugas/v_footer' );
    }

    function ganti_password() {
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/v_ganti_password' );
        $this->load->view( 'petugas/v_footer' );
    }

    function ganti_password_aksi() {
        $baru = $this->input->post( 'password_baru' );
        $ulang = $this->input->post( 'password_ulang' );

        $this->form_validation->set_rules( 'password_baru', 'Password Baru', 'required|matches[password_ulang]' );
        $this->form_validation->set_rules( 'password_ulang', 'Ulangi Password', 'required' );

        if ( $this->form_validation->run() != false ) {
            $id = $this->session->userdata( 'id' );

            $where = array( 'id' => $id );

            $data = array( 'password' => md5( $baru ) );

            $this->Mlogin->update_data( $where, $data, 'petugas' );

            redirect( base_url().'Petugas/Chome/ganti_password/?alert=sukses' );

        } else {
            $this->load->view( 'petugas/v_header' );
            $this->load->view( 'petugas/v_ganti_password' );
            $this->load->view( 'petugas/v_footer' );
        }
    }
}