<?php
defined( 'BASEPATH' ) OR exit ( 'no direct script access allowed' );

class Claporan extends CI_Controller {
    function __construct()
 {
        parent::__construct();

        $this->load->model( 'Mtrans_obat' );
        $this->load->model( 'Mpendaftaran' );

        $this->load->model( 'Mpemeriksaan' );
        if ( $this->session->userdata( 'status' ) != 'kepala_login' ) {
            redirect( base_url().'CLogin?alert=belum_login' );
        }
    }

    function pendaftaran_laporan() {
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
        //$data['total_pendaftaran'] = $this->Mpendaftaran->hitungJumlahPendaftar();
        $this->load->view( 'kepala/v_header' );
        $this->load->view( 'kepala/Vlaporan/pendaftaran_laporan', $data );
        $this->load->view( 'kepala/v_footer' );
    }

    function pendaftaran_cetak() {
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
            $this->load->view( 'kepala/Vlaporan/pendaftaran_cetak', $data );

        } else {
            redirect( base_url().'kepala/Cpendaftaran' );

        }

    }
    //transaksi laporan obat

    function transobat_laporan() {
        $data['obat'] = $this->Mtrans_obat->get_data( 'obat' )->result();

        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['obat'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $obat = $this->input->get( 'obat' );
            //mengamil tanggal yang ada diinputkan
            $data['trans_obat'] = $this->db->query( "
            SELECT
                obat.id_obat,
                obat.nama_obat,
                obat.satuan,
                obat.stok,
                resep.id_pemeriksaan,
                pemeriksaan.id_periksa,
                pasien.nama_pasien,
                trans_obat.id_trans,
                trans_obat.tgl_transaksi,
                trans_obat.jumlah_obat,
                trans_obat.aturan_pakai

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN resep on resep.id_resep = trans_obat.resep_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = resep.id_pemeriksaan
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
            WHERE trans_obat.tgl_transaksi >= '$mulai' and trans_obat.tgl_transaksi <= '$sampai' and obat.id_obat='$obat'                
            ORDER BY trans_obat.id_trans DESC

            " )->result();

        } else {
            //ini untuk mengambil data transaksi diurutkan berdasarkan dari terlama
            $data['trans_obat'] = $this->db->query( "
            SELECT
            obat.id_obat,
            obat.nama_obat,
            obat.satuan,
            obat.stok,
            resep.id_pemeriksaan,
            pemeriksaan.id_periksa,
            pasien.nama_pasien,
            trans_obat.id_trans,
            trans_obat.tgl_transaksi,
            trans_obat.jumlah_obat,
            trans_obat.aturan_pakai

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN resep on resep.id_resep = trans_obat.resep_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = resep.id_pemeriksaan
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
             ORDER BY trans_obat.id_trans DESC
            " )->result();
        }
        $this->load->view( 'kepala/v_header' );
        $this->load->view( 'kepala/Vlaporan/transobat_laporan', $data );
        $this->load->view( 'kepala/v_footer' );
    }

    function transobat_cetak() {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['obat'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $obat = $this->input->get( 'obat' );
            //ini untuk mengambil tanggal yang telahdiinpukan sebelumnya
            $data['trans_obat'] = $this->db->query( "
            SELECT
                obat.id_obat,
                obat.nama_obat,
                obat.satuan,
                obat.stok,
                resep.id_pemeriksaan,
                pemeriksaan.id_periksa,
                pemeriksaan.id_pendaftaran,
                pasien.no_rm,
                pasien.nama_pasien,
                trans_obat.id_trans,
                trans_obat.tgl_transaksi,
                trans_obat.jumlah_obat,
                trans_obat.aturan_pakai

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN resep on resep.id_resep = trans_obat.resep_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = resep.id_pemeriksaan
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
            WHERE trans_obat.tgl_transaksi >= '$mulai' and trans_obat.tgl_transaksi <= '$sampai' and obat.id_obat='$obat'              
            ORDER BY trans_obat.id_trans DESC
            " )->result();

            //$data['total'] = $this->db->query( "sum('$total')" )->result();

            $data['total'] = $this->Mtrans_obat->get_sum_count();
            $data['namaobat'] = $this->Mtrans_obat->get_nama_obat();
            $this->load->view( 'kepala/Vlaporan/transobat_cetak', $data );
        } else {
            redirect( base_url().'Kepala/Ctrans_obat' );
        }
    }

    //end transaksi laporan obat

    function pemeriksaan_laporan() {
        $data['poliklinik'] = $this->Mpemeriksaan->get_data( 'poliklinik' )->result();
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
        //$data['total_pendaftaran'] = $this->Mpemeriksaan->hitungJumlahPendaftar();
        $this->load->view( 'kepala/v_header' );
        $this->load->view( 'kepala/Vlaporan/pemeriksaan_laporan', $data );
        $this->load->view( 'kepala/v_footer' );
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

            $data['totaljk'] = $this->Mpemeriksaan->get_sum_count();
            $this->load->view( 'kepala/Vlaporan/pemeriksaan_cetak', $data );

        } else {
            redirect( base_url().'Kepala/Claporan' );

        }

    }

}