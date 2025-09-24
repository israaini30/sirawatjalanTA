<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Ckk extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mkk' );
        $this->load->library( 'form_validation' );

    }
    //CRUD POLI

    function index() {

        $data['kartu_keluarga'] = $this->Mkk->getKk();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vkk/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vkk/tambah' );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah_aksi() {
        $no_kk = $this->input->post( 'no_kk' );
        $nama_kk = $this->input->post( 'nama_kk' );
        $alamat = $this->input->post( 'alamat' );
        $data = array(
            'no_kk'=>$no_kk,
            'nama_kk'=>$nama_kk,
            'alamat'=>$alamat
        );
        $sql = $this->db->query( "select * from kartu_keluarga where no_kk='$no_kk'" );
        $cek_nik = $sql->num_rows();
        $this->form_validation->set_rules( 'no_kk', 'No kk', 'required|is_unique[kartu_keluarga.no_kk]' );
        if ( $cek_nik>0 && $this->form_validation->run() == FALSE ) {
            $this->load->view( 'admin/v_header' );
            $this->load->view( 'admin/Vkk/tambah' );
            $this->load->view( 'admin/v_footer' );

        } else {
            $this->Mkk->insert_data( $data, 'kartu_keluarga' );
            $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
            redirect( base_url().'Admin/Ckk' );

        }
    }

    function edit( $id ) {
        $data['kartu_keluarga'] = $this->Mkk->getId( $id )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vkk/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {

        // update data ke database
        $this->Mkk->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data poliklinik
        redirect( base_url().'Admin/Ckk' );
    }

    function hapus( $id ) {
        $this->Mkk->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Admin/Ckk' );
    }
    //End CRUD POLIKLINIK

}