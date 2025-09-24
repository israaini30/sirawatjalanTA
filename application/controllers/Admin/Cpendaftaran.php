<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cpendaftaran extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mpendaftaran' );

    }
    //CRUD PENDAFTARAN

    function index() {
        $data['pendaftaran'] = $this->Mpendaftaran->getPendaftaran();
        //$data['pendaftaran'] = $this->db->query( 'select * from pendaftaran,pasien,poliklinik,petugas where pendaftaran.no_rm=pasien.no_rm  and pendaftaran.id_poli=poliklinik.id_poli and pendaftaran.id_petugas=petugas.id order by id_daftar desc' )->result();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpendaftaran/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $data['pasien'] = $this->Mpendaftaran->getPasien();
        $data['poliklinik'] = $this->Mpendaftaran->getPoliklinik();
        $data['petugas'] = $this->Mpendaftaran->getPetugas();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpendaftaran/tambah', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah_aksi() {

        // insert data ke database
        $this->Mpendaftaran->insert();
        // mengalihkan halaman ke halaman data pendaftaran
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Admin/Cpendaftaran' );
    }

    function edit( $id ) {
        $data['pasien'] = $this->Mpendaftaran->getPasien();
        $data['poliklinik'] = $this->Mpendaftaran->getPoliklinik();
        $data['petugas'] = $this->Mpendaftaran->getPetugas();

        $data['pendaftaran'] = $this->Mpendaftaran->getId( $id )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpendaftaran/edit', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function update() {
        $this->Mpendaftaran->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data anggota
        redirect( base_url().'Admin/Cpendaftaran' );
    }

    function hapus( $id )
 {
        $this->Mpendaftaran->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );
        redirect( base_url().'Admin/Cpendaftaran' );
    }

    function laporan() {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            //mengambil tgl
            $data['pendaftaran'] = $this->db->query( "
            select 
                pasien.nama_pasien,
                pasien.umur,
                pendaftaran.no_rm,
                pendaftaran.tgl_kunjungan,
                pasien.jenis_kartu,
                pendaftaran.id_daftar,
                poliklinik.nama_poli,
                petugas.nama

              FROM   pendaftaran
              INNER JOIN pasien ON pasien.no_rm=pendaftaran.no_rm
              INNER JOIN poliklinik ON poliklinik.id_poli=pendaftaran.id_poli
              INNER JOIN petugas ON petugas.id=pendaftaran.id_petugas
            where date(tgl_kunjungan)>= '$mulai' and date(tgl_kunjungan)<='$sampai'order by tgl_kunjungan desc" )->result();

        } else {
            //ini untuk mengambil data pendaftaran dari database dan ini akan diurutkan data dari yang yang terklama ke yang terkecil
            $data['pendaftaran'] = $this->db->query( "
            select 
            pasien.nama_pasien,
            pasien.umur,
            pendaftaran.no_rm,
            pendaftaran.tgl_kunjungan,
            pasien.jenis_kartu,
            pendaftaran.id_daftar,
            poliklinik.nama_poli,
            petugas.nama

           
          FROM   pendaftaran
          INNER JOIN pasien ON pasien.no_rm=pendaftaran.no_rm
          INNER JOIN poliklinik ON poliklinik.id_poli=pendaftaran.id_poli
          INNER JOIN petugas ON petugas.id=pendaftaran.id_petugas
            order by tgl_kunjungan desc" )->result();
        }
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpendaftaran/laporan', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function cetak() {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            //mengambil tgl
            $data['pendaftaran'] =
            $this->db->query( "
            select 
                pasien.nama_pasien,
                pasien.umur,
                pendaftaran.no_rm,
                pendaftaran.tgl_kunjungan,
                pasien.jenis_kartu,
                pendaftaran.id_daftar,
                poliklinik.nama_poli,
                petugas.nama
           
            FROM   pendaftaran
            INNER JOIN pasien ON pasien.no_rm=pendaftaran.no_rm
            INNER JOIN poliklinik ON poliklinik.id_poli=pendaftaran.id_poli
            INNER JOIN petugas ON petugas.id=pendaftaran.id_petugas
            where date(tgl_kunjungan)>= '$mulai' and date(tgl_kunjungan)<='$sampai'order by tgl_kunjungan desc" )->result();
            $data['total_pendaftaran'] = $this->Mpendaftaran->get_count_pendaftaran();
            $data['total_bayar'] = $this->Mpendaftaran->get_sum_bayar();

            $this->load->view( 'admin/Vpendaftaran/cetak', $data );

        } else {
            redirect( base_url().'Admin/Cpendaftaran' );

        }

    }

    //END CRUD PENDAFTARAN

}