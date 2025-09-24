<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class CHome extends CI_Controller {
    function __construct()
 {
        parent::__construct();
        $this->load->model( 'Mlogin' );

        //cek session login jika status tidak sama dengan session telah_login yang ada di CLogin artinya pengguna
        //belum login maka halaman akan dialihkan ke login
        if ( $this->session->userdata( 'status' ) != 'admin_login' ) {
            redirect( base_url().'CLogin?alert=belum_login' );
        }
    }

    public function index() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/v_index' );
        $this->load->view( 'admin/v_footer' );
    }

    public function keluar() {
        $this->session->sess_destroy();
        redirect( 'CLogin?alert=logout' );

    }

    public function ganti_password() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/v_ganti_password' );
        $this->load->view( 'admin/v_footer' );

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
            $this->Mlogin->update_data( $where, $data, 'admin' );
            redirect( base_url().'Admin/CHome/ganti_password/?alert=sukses' );
        } else {
            $this->load->view( 'admin/v_header' );
            $this->load->view( 'admin/v_ganti_password' );
            $this->load->view( 'admin/v_footer' );
        }
    }

}