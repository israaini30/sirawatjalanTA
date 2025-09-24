<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cpemeriksaan extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mpemeriksaan' );
        $this->load->model( 'Mtrans_obat' );

    }
    //CRUD PEMERIKSAAN

    function index() {
        $data['pemeriksaan'] = $this->Mpemeriksaan->getPemeriksaan();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vpemeriksaan/index', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function tambah() {
        //mengmbil data pendaftaran yang berstatus 1 pada pendaftaran
        $data['trans_obat'] = $this->Mtrans_obat->getTrans();
        $data['periksa_id'] = $this->Mtrans_obat->get_id_periksa( $this->session->userdata( 'id_periksa' ) );
        $data['obat'] = $this->Mtrans_obat->getObat();
        $data['pendaftaran'] = $this->Mpemeriksaan->getPendaftaran();
        $data['dokter'] = $this->Mpemeriksaan->getDokter();
        $data['diagnosa'] = $this->Mpemeriksaan->getDiagnosa();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vpemeriksaan/tambah', $data );
        $this->load->view( 'petugas/v_footer' );

    }

    function selesai_periksa() {

        $data['trans_obat'] = $this->Mpemeriksaan->selesai_periksa();

        // mengalihkan halaman ke halaman data buku
        redirect( base_url().'Petugas/Cpemeriksaan' );
    }

    function tambah_aksi() {

        $this->Mpemeriksaan->insert();
        $this->session->set_flashdata( 'ReturnCode1', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
        redirect( base_url().'Petugas/Cpemeriksaan/tambah' );

    }

    public function pasien_detail( $id ) {
        $data['pasien'] = $this->db->query( 'select * from pasien,pemeriksaan where pasien.no_rm=pemeriksaan.id_periksa order by no_rm desc' )->result();

        $where = array( 'id_periksa' => $id );
        $data['periksa'] = $this->Mpemeriksaan->edit_data( $where, 'pemeriksaan' )->result();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/pemeriksaan/v_pasien_detail', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function pemeriksaan_rujuk( $id ) {
        $where = array(
            'id_periksa'=>$id
        );
        //mengambil data pemrriksaan yang ber id-tersebut
        $data = $this->Mpemeriksaan->edit_data( $where, 'pemeriksaan' )->row();
        $daftar = $data->id_pendaftaran;
        //mengembalikan status pendaftaran jadi 1 sedang proses
        $x = array(
            'id_daftar'=>$daftar
        );
        $y = array(
            'pendaftaran_status'=>3
        );
        $this->Mpemeriksaan->update_data( $x, $y, 'pendaftaran' );
        //menghapus data pemeriksaan dari database sesuai dengan id
        $this->Mpemeriksaan->delete_data( $where, 'pemeriksaan' );
        //mengalihkan ke halaman
        redirect( base_url().'petugas/pemeriksaan' );

    }

    function pemeriksaan_selesai( $id ) {
        $where = array(
            'id_periksa'=>$id
        );
        //mengambil data pemeriksaan yang mempunyai id tersebut
        $data = $this->Mpemeriksaan->edit_data( $where, 'pemeriksaan' )->row();
        $daftar = $data->id_pendaftaran;
        $x = array(
            'id_daftar'=>$daftar
        );
        $y = array(
            'pendaftaran_status'=>3
        );
        $this->Mpemeriksaan->update_data( $x, $y, 'pendaftaran' );
        //mwengubah status pemeriksaan jadi selesai
        $this->Mpemeriksaan->update_data( $where, array( 'status'=>3 ), 'pemeriksaan' );
        redirect( base_url().'Petugas/Cpemeriksaan' );

    }

    public function detail( $id ) {
        $data['pemeriksaan'] = $this->Mpemeriksaan->getId( $id )->result();

        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vpemeriksaan/detail', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function edit( $id ) {
        $data['pendaftaran'] = $this->Mpemeriksaan->getPendaftarann();
        $data['dokter'] = $this->Mpemeriksaan->getDokter();
        $data['pemeriksaan'] = $this->Mpemeriksaan->getId( $id )->result();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vpemeriksaan/edit', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function update() {

        $this->Mpemeriksaan->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di edit</div>' );
        redirect( base_url().'Petugas/Cpemeriksaan' );
    }

    function hapus( $id ) {
        // menghapus data pemeriksaan dari database sesuai id
        $this->Mpemeriksaan->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );

        // mengalihkan halaman ke halaman data buku
        redirect( base_url().'Petugas/Cpemeriksaan' );
    }

    function pemeriksaan_laporan() {
        $data['poliklinik'] = $this->Mpemeriksaan->getPoliklinik();
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['poliklinik'] ) && isset( $_GET['jenis_kartu'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $poliklinik = $this->input->get( 'poliklinik' );
            $jenis_kartu = $this->input->get( 'jenis_kartu' );

            //mengambil tgl

            $data['pemeriksaan'] = $this->db->query( "
            select 
                pendaftaran.no_rm,
                pemeriksaan.id_periksa,
                pendaftaran.id_daftar,
                pendaftaran.pendaftaran_status,
                poliklinik.id_poli,
                poliklinik.nama_poli, 
                pasien.nama_pasien,
                pasien.umur,
                pasien.jenis_kartu,
                pasien.jk,
                pemeriksaan.tgl_periksa,
                pemeriksaan.tensi,
                pemeriksaan.anamnesa,
                pemeriksaan.terapi,
                pemeriksaan.tindakan,
                pemeriksaan.ket,
                pemeriksaan.status,
                dokter.nama_dokter,
                dokter.spesialis,
                diagnosa.nama_diagnosa
            from pemeriksaan
            INNER JOIN pendaftaran ON pendaftaran.id_daftar = pemeriksaan.id_pendaftaran
            INNER JOIN poliklinik ON poliklinik.id_poli = pendaftaran.id_poli
            INNER JOIN pasien ON pasien.no_rm = pendaftaran.no_rm
            INNER JOIN diagnosa ON diagnosa.id_diagnosa = pemeriksaan.diagnosa_id
            INNER JOIN dokter ON dokter.nip = pemeriksaan.id_dokter
            WHERE pemeriksaan.tgl_periksa >='$mulai' and pemeriksaan.tgl_periksa <='$sampai' and poliklinik.id_poli = '$poliklinik' and pasien.jenis_kartu='$jenis_kartu'
            ORDER BY pemeriksaan.id_periksa
            
            " )->result();

        } else {
            //ini untuk mengambil data pemeriksaan dari database dan ini akan diurutkan data dari yang yang terklama ke yang terkecil

            $data['pemeriksaan'] = $this->db->query( "
            select 
                pendaftaran.no_rm,
                pemeriksaan.id_periksa,
                pendaftaran.id_daftar,
                pendaftaran.pendaftaran_status,
                poliklinik.id_poli,
                poliklinik.nama_poli, 
                pasien.nama_pasien,
                pasien.umur,
                pasien.jenis_kartu,
                pasien.jk,
                pemeriksaan.tgl_periksa,
                pemeriksaan.tensi,
                pemeriksaan.anamnesa,
                pemeriksaan.terapi,
                pemeriksaan.tindakan,
                pemeriksaan.ket,
                pemeriksaan.status,
                dokter.nama_dokter,
                dokter.spesialis,
                diagnosa.nama_diagnosa
            from pemeriksaan
            INNER JOIN pendaftaran ON pendaftaran.id_daftar = pemeriksaan.id_pendaftaran
            INNER JOIN poliklinik ON poliklinik.id_poli = pendaftaran.id_poli
            INNER JOIN pasien ON pasien.no_rm = pendaftaran.no_rm
            INNER JOIN diagnosa ON diagnosa.id_diagnosa = pemeriksaan.diagnosa_id
            INNER JOIN dokter ON dokter.nip = pemeriksaan.id_dokter
            ORDER BY pemeriksaan.id_periksa
            " )->result();
        }

        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vpemeriksaan/pemeriksaan_laporan', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function pemeriksaan_cetak() {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['poliklinik'] ) && isset( $_GET['jenis_kartu'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $poliklinik = $this->input->get( 'poliklinik' );
            $jenis_kartu = $this->input->get( 'jenis_kartu' );

            //mengambil tgl

            $data['pemeriksaan'] =
            $this->db->query( "
            select 
                pendaftaran.no_rm,
                pemeriksaan.id_periksa,
                pendaftaran.id_daftar,
                pendaftaran.pendaftaran_status,
                poliklinik.id_poli,
                poliklinik.nama_poli, 
                pasien.nama_pasien,
                pasien.umur,
                pasien.jenis_kartu,
                pasien.jk,
                pendaftaran.pendaftaran_status,
                pemeriksaan.tgl_periksa,
                pemeriksaan.tensi,
                pemeriksaan.anamnesa,
                pemeriksaan.terapi,
                pemeriksaan.tindakan,
                pemeriksaan.status,
                pemeriksaan.ket,
                dokter.nama_dokter,
                dokter.spesialis,
                diagnosa.nama_diagnosa
            from pemeriksaan
            INNER JOIN pendaftaran ON pendaftaran.id_daftar = pemeriksaan.id_pendaftaran
            INNER JOIN poliklinik ON poliklinik.id_poli = pendaftaran.id_poli
            INNER JOIN pasien ON pasien.no_rm = pendaftaran.no_rm
            INNER JOIN diagnosa ON diagnosa.id_diagnosa = pemeriksaan.diagnosa_id
            INNER JOIN dokter ON dokter.nip = pemeriksaan.id_dokter
            WHERE pemeriksaan.tgl_periksa >='$mulai' and pemeriksaan.tgl_periksa <='$sampai' and poliklinik.id_poli = '$poliklinik' and pasien.jenis_kartu='$jenis_kartu'
            ORDER BY pemeriksaan.id_periksa
            " )->result();

            $data['totaljk'] = $this->Mpemeriksaan->get_sum_count();

            $this->load->view( 'petugas/Vpemeriksaan/pemeriksaan_cetak', $data );

        } else {
            redirect( base_url().'Petugas/Cpemeriksaan' );

        }

    }
    //END CRUD PEMERIKSAAN

}