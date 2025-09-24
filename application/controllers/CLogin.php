<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class CLogin extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model( 'Mlogin' );

    }

    public function index() {
        $this->load->view( 'v_login' );
    }

    function login_aksi() {
        $username = $this->input->post( 'username' );
        $password = $this->input->post( 'password' );
        $sebagai = $this->input->post( 'sebagai' );

        $this->form_validation->set_rules( 'username', 'Username', 'required' );
        $this->form_validation->set_rules( 'password', 'Password', 'required' );

        if ( $this->form_validation->run() != false ) {
            $where = array(
                'username' => $username,
                'password' => md5( $password )
            );

            if ( $sebagai == 'admin' ) {
                $cek = $this->Mlogin->cek_login( 'admin', $where )->num_rows();
                $data = $this->Mlogin->cek_login( 'admin', $where )->row();

                if ( $cek > 0 ) {
                    $data_session = array(
                        'id' => $data->id,
                        'username' => $data->username,
                        'status' => 'admin_login'
                    );

                    $this->session->set_userdata( $data_session );

                    redirect( base_url().'Admin/CHome' );
                } else {
                    redirect( base_url().'CLogin?alert=gagal' );
                }

            } else if ( $sebagai == 'petugas' ) {
                $cek = $this->Mlogin->cek_login( 'petugas', $where )->num_rows();
                $data = $this->Mlogin->cek_login( 'petugas', $where )->row();

                if ( $cek > 0 ) {
                    $data_session = array(
                        'id' => $data->id,
                        'nama' => $data->nama,
                        'username' => $data->username,
                        'status' => 'petugas_login'
                    );

                    $this->session->set_userdata( $data_session );

                    redirect( base_url().'Petugas/Chome' );
                } else {
                    redirect( base_url().'CLogin?alert=gagal' );
                }

            } else if ( $sebagai == 'apoteker' ) {
                $cek = $this->Mlogin->cek_login( 'apoteker', $where )->num_rows();
                $data = $this->Mlogin->cek_login( 'apoteker', $where )->row();

                if ( $cek > 0 ) {
                    $data_session = array(
                        'id' => $data->id,
                        'nama' => $data->nama,
                        'username' => $data->username,
                        'status' => 'apoteker_login'
                    );

                    $this->session->set_userdata( $data_session );

                    redirect( base_url().'Apoteker/CHome' );
                } else {
                    redirect( base_url().'CLogin?alert=gagal' );
                }

            } else if ( $sebagai == 'kepala_puskesmas' ) {
                $cek = $this->Mlogin->cek_login( 'kepala_puskesmas', $where )->num_rows();
                $data = $this->Mlogin->cek_login( 'kepala_puskesmas', $where )->row();

                if ( $cek > 0 ) {
                    $data_session = array(
                        'id' => $data->id,
                        'nama' => $data->nama,
                        'username' => $data->username,
                        'status' => 'kepala_login'
                    );

                    $this->session->set_userdata( $data_session );

                    redirect( base_url().'Kepala/CHome' );
                } else {
                    redirect( base_url().'CLogin?alert=gagal' );
                }

            }
        } else {
            $this->load->view( 'v_login' );
        }

    }
}