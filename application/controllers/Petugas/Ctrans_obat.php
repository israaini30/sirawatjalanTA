<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Ctrans_obat extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mtrans_obat' );

    }

    //Transaksi obat

    function index() {
        $data['trans_obat'] = $this->Mtrans_obat->getTransobat();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vtransobat/index', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function tambah() {
        $data['obat'] = $this->Mtrans_obat->getObat();
        $data['resep'] = $this->Mtrans_obat->getResep();
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vtransobat/tambah', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function tambah_aksi() {
        $id_trans = $this->input->post( 'id_trans' );
        $obat = $this->input->post( 'obat' );
        $id_periksa = $this->input->post( 'id_periksa' );
        $tgl_transaksi = $this->input->post( 'tgl_transaksi' );
        $jumlah_obat = $this->input->post( 'jumlah_obat' );
        $aturan_pakai = $this->input->post( 'aturan_pakai' );
        $data = array(
            'id_trans'=>$id_trans,
            'obat_id'=>$obat,
            'id_periksa'=>$id_periksa,
            'tgl_transaksi'=>$tgl_transaksi,
            'jumlah_obat'=>$jumlah_obat,
            'aturan_pakai'=>$aturan_pakai
        );

        $status_update = $this->Mtrans_obat->sum_data( $jumlah_obat, $obat );

        if ( !$status_update ) {
            $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-danger\' id=\'alert\'><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> STOK OBAT HABIS</div>' );
            redirect( base_url().'Petugas/Cpemeriksaan/tambah' );

        }
        $this->Mtrans_obat->insert_data( $data, 'trans_obat' );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Obat berhasil Ditambahkan</div>' );
        redirect( base_url().'Petugas/Cpemeriksaan/tambah' );

    }

    function hapus( $id ) {

        $transObat = $this->db->query( "
            select 
                trans_obat.jumlah_obat,
                obat.stok,
                obat.id_obat
            from trans_obat
            inner join obat on obat.id_obat = trans_obat.obat_id
            where id_trans={$id}
        " )->result();
        $transObat = $transObat[0];

        // [trasn_obat_join]
        // [trasn_obat_join, trasn_obat_join, ]

        $idObat = $transObat->id_obat ;
        $jumlahObat = $transObat->jumlah_obat + $transObat->stok ;

        // return print_r( 'test' );

        $where = array(
            'id_trans' => $id
        );

        // menghapus data resep dari database sesuai id
        $this->Mtrans_obat->delete_data( $where, 'trans_obat' );

        // $deleteTrasnObat = $this->db->where( 'id_trans', $id );
        // $deleteTrasnObat->delete( 'trans_obat' );

        $updateObat = $this->db->where( 'id_obat', $idObat ) ;
        $updateObat->update( 'obat', [
            'stok' => $jumlahObat,
        ] );

        $this->session->set_flashdata( 'ReturnCodeq', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Transaksi berhasil dibatalkan</div>' );

        // mengalihkan halaman ke halaman data resep
        redirect( base_url().'Petugas/Cpemeriksaan/tambah' );
    }

    function trans_obat_batal( $id ) {
        $where = array(
            'id_trans' => $id
        );

        $this->Mtrans_obat->batal_trans( ['jumlah_obat'], ['obat_id'] );
        // menghapus data resep dari database sesuai id
        $this->Mtrans_obat->delete_data( $where, 'trans_obat' );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );

        // mengalihkan halaman ke halaman data resep
        redirect( base_url().'Petugas/Ctrans_obat' );
    }

    function transaksi_batalkan( $id ) {
        $where = array(
            'id_trans'=>$id
        );
        //mengambil data pemrriksaan yang ber id-tersebut
        $data = $this->Mtrans_obat->edit_data( $where, 'trans_obat' )->row();
        $obat = $data->obat_id;

        //mengembalikan status pendaftaran jadi 1 sedang proses
        $x = array(
            'id_obat'=>$obat
        );
        $y = array(
            'stok'=>( ['jumlah_data']+['stok'] )
        );
        $this->Mtrans_obat->update_data( $x, $y, 'obat' );
        //menghapus data transaksi dari database sesuai dengan id
        $this->Mtrans_obat->delete_data( $where, 'trans_obat' );
        //mengalihkan ke halaman
        redirect( base_url().'Petugas/Ctrans_obat' );

    }

    //end transaksi

    //transaksi laporan obat

    function laporan_obat() {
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
                trans_obat.id_periksa,
                pasien.nama_pasien,
                trans_obat.id_trans,
                trans_obat.tgl_transaksi,
                trans_obat.jumlah_obat,
                trans_obat.aturan_pakai

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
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
            pemeriksaan.id_periksa,
            pasien.nama_pasien,
            trans_obat.id_trans,
            trans_obat.tgl_transaksi,
            trans_obat.jumlah_obat,
            trans_obat.aturan_pakai

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
             ORDER BY trans_obat.id_trans DESC
            " )->result();
        }
        $this->load->view( 'apoteker/v_header' );
        $this->load->view( 'apoteker/Vtransobat/transobat_laporan', $data );
        $this->load->view( 'apoteker/v_footer' );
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
                INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
                INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
                INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
            WHERE trans_obat.tgl_transaksi >= '$mulai' and trans_obat.tgl_transaksi <= '$sampai' and obat.id_obat='$obat'              
            ORDER BY trans_obat.id_trans DESC
            " )->result();

            //$data['total'] = $this->db->query( "sum('$total')" )->result();

            $data['total'] = $this->Mtrans_obat->get_sum_count();
            $data['namaobat'] = $this->Mtrans_obat->get_nama_obat();

            $this->load->view( 'apoteker/Vtransobat/transobat_cetak', $data );
        } else {
            redirect( base_url().'Apoteker/Ctrans_obat' );
        }
    }

    function laporan_resep() {

        //$data['ambilresep'] = $this->Mtrans_obat->get_data( 'resep' )->result();

        $data['ambilperiksa'] = $this->db->query( "
            SELECT 
                pemeriksaan.id_periksa,
                pemeriksaan.tgl_periksa,
                pemeriksaan.id_pendaftaran,
                pasien.nama_pasien
            
            FROM pemeriksaan
            INNER JOIN pendaftaran ON pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien ON pasien.no_rm=pendaftaran.no_rm
            ORDER BY pemeriksaan.tgl_periksa desc
            
            " )->result();

        if ( isset( $_GET['pemeriksaan'] ) && isset( $_GET['tgl_mulai'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $pemeriksaan = $this->input->get( 'pemeriksaan' );
            //mengamil tanggal yang ada diinputkan
            $data['trans_resep'] = $this->db->query( "
            SELECT
                obat.id_obat,
                obat.nama_obat,
                obat.satuan,
                obat.stok,
                pemeriksaan.id_periksa,
                pasien.nama_pasien,
                trans_obat.id_trans,
                trans_obat.tgl_transaksi,
                trans_obat.id_periksa,
                trans_obat.jumlah_obat,
                trans_obat.aturan_pakai

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
            WHERE pemeriksaan.id_periksa='$pemeriksaan' AND tgl_transaksi='$mulai'
            " )->result();

        } else {
            //ini untuk mengambil data transaksi diurutkan berdasarkan dari terlama
            $data['trans_resep'] = $this->db->query( "
            SELECT
            obat.id_obat,
            obat.nama_obat,
            obat.satuan,
            obat.stok,
            pemeriksaan.id_periksa,
            pasien.nama_pasien,
            trans_obat.id_trans,
            trans_obat.tgl_transaksi,
            trans_obat.jumlah_obat,
            trans_obat.aturan_pakai

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
            " )->result();
        }
        $this->load->view( 'petugas/v_header' );
        $this->load->view( 'petugas/Vtransobat/laporan_resep', $data );
        $this->load->view( 'petugas/v_footer' );
    }

    function resep_cetak() {
        if ( isset( $_GET['pemeriksaan'] ) && isset( $_GET['tgl_mulai'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $pemeriksaan = $this->input->get( 'pemeriksaan' );
            //ini untuk mengambil tanggal yang telahdiinpukan sebelumnya
            $data['ambilperiksa'] = $this->db->query( "
            SELECT
                
                pemeriksaan.id_periksa,
                pemeriksaan.id_pendaftaran,
                dokter.nama_dokter,
                pendaftaran.tgl_kunjungan,
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.no_kk,
                pasien.umur,
                diagnosa.nama_diagnosa

            FROM pemeriksaan
            INNER JOIN diagnosa ON diagnosa.id_diagnosa= pemeriksaan.diagnosa_id
            INNER JOIN dokter on dokter.nip=pemeriksaan.id_dokter
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
            WHERE pemeriksaan.id_periksa='$pemeriksaan' 
            " )->result();

            $data['trans_obat'] = $this->db->query( "
            SELECT
                pemeriksaan.id_periksa,
                pemeriksaan.id_pendaftaran,
                dokter.nama_dokter,
                pendaftaran.tgl_kunjungan,
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.no_kk,
                pasien.umur,
                diagnosa.nama_diagnosa,
                trans_obat.obat_id,
                trans_obat.jumlah_obat,
                trans_obat.aturan_pakai,
                trans_obat.tgl_transaksi,
                obat.nama_obat,
                obat.satuan

            FROM trans_obat
            INNER JOIN obat on obat.id_obat = trans_obat.obat_id
            INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
            INNER JOIN diagnosa ON diagnosa.id_diagnosa= pemeriksaan.diagnosa_id
            INNER JOIN dokter on dokter.nip=pemeriksaan.id_dokter
            INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
            WHERE pemeriksaan.id_periksa='$pemeriksaan' AND tgl_transaksi='$mulai'
            " )->result();

            //$data['total'] = $this->db->query( "sum('$total')" )->result();

            $data['banyak'] = $this->Mtrans_obat->get_count_obat();
            // $data['namaobat'] = $this->Mtrans_obat->get_nama_obat();

            $this->load->view( 'petugas/Vtransobat/resep_cetak', $data );
        } else {
            redirect( base_url().'Petugas/Ctrans_obat' );
        }
    }

    //end transaksi laporan obat

}