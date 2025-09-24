<?php

class Mtrans_obat extends CI_Model {
    function getTransobat() {
        $query = $this->db->query( "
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
        ORDER BY trans_obat.id_trans DESC
        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getTrans() {
        $query = $this->db->query( "
        SELECT
                obat.id_obat,
                obat.nama_obat,
                obat.satuan,
                obat.stok,
                pemeriksaan.status,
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
            where pemeriksaan.status=1
        ORDER BY trans_obat.id_trans DESC

        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }
    }

    function get_id_periksa () {
        // $sql = "Select id_periksa from pemeriksaan where status=1
        //             ";
        // $result = $this->db->query( $sql );

        // return $result->row();
        $query = $this->db->query( "
        SELECT
         id_periksa from pemeriksaan where status=1
        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function selesai_periksa() {
        $sql = "UPDATE pemeriksaan SET status = 4 WHERE status=1
                    ";
        $result = $this->db->query( $sql );
        return $result->row();

    }

    function getResep() {
        $query = $this->db->query( "
        SELECT resep.id_resep, resep.id_pemeriksaan, pemeriksaan.id_pendaftaran, pasien.nama_pasien FROM resep INNER JOIN pemeriksaan on pemeriksaan.id_periksa=resep.id_pemeriksaan INNER JOIN pendaftaran ON pendaftaran.id_daftar=pemeriksaan.id_pendaftaran INNER JOIN pasien ON pasien.no_rm=pendaftaran.no_rm
        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getId( $id ) {
        $where = array( 'id_trans' => $id );
        return $this->db->get_where( 'trans_obat', $where );

    }

    function getObat() {
        $query = $this->db->query( "
        SELECT * from obat
        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }
    //untuk insert data

    function update_data( $where, $data, $table ) {
        $this->db->where( $where );
        $this->db->update( $table, $data );
    }

    function insert() {
        $pemeriksaan = $this->input->post( 'pemeriksaan' );
        $status = $this->input->post( 'status_resep' );

        $data = array(
            'id_pemeriksaan'=>$pemeriksaan,
            'status_resep'=>$status,

        );
        $this->db->insert( 'resep', $data );
        $x = array(
            'id_periksa'=>$pemeriksaan
        );
        $y = array(
            'status'=>4
        );
        //ini untuk database
        $this->Mresep->update_data( $x, $y, 'pemeriksaan' );
    }

    function getPemeriksaan() {
        $query = $this->db->query( 'SELECT * from pemeriksaan' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function update() {
        $id = $this->input->post( 'id_resep' );
        $pemeriksaan = $this->input->post( 'pemeriksaan' );
        $status = $this->input->post( 'status_resep' );

        $where = array(
            'id_resep' => $id
        );

        $data = array(
            'id_pemeriksaan'=>$pemeriksaan,
            'status_resep'=>$status,
        );
        $this->db->where( $where );
        $this->db->update( 'resep', $data );
    }

    function delete( $id ) {
        $where = array( 'id_resep' => $id );
        $this->db->where( $where );
        $this->db->delete( 'resep' );
    }

    function cek_login( $table, $where ) {
        return $this->db->get_where( $table, $where );
    }

    function get_data( $table ) {
        return $this->db->get( $table );
    }
    //untuk inert data

    function get_sum_count_if () {
        $sql = "Select count(if(obat_id='OBAT0004',obat_id,NULL))as obat_id,
                sum(if(obat_id='OBAT0001',jumlah_obat, NULL))as jumlah_obat
                from trans_obat
                    ";
        $result = $this->db->query( $sql );
        return $result->row();

    }

    function get_sum_count () {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['obat'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $obat = $this->input->get( 'obat' );
            $sql = "Select sum(jumlah_obat)as jumlah_obat
                from trans_obat
                INNER JOIN obat on obat.id_obat = trans_obat.obat_id
                INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
                INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
                INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
                WHERE trans_obat.tgl_transaksi >= '$mulai' and trans_obat.tgl_transaksi <= '$sampai' and obat.id_obat='$obat'
                    ";
            $result = $this->db->query( $sql );
            return $result->row();

        }
    }

    function get_nama_obat () {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['obat'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $obat = $this->input->get( 'obat' );
            $sql = "Select obat.nama_obat,
                    obat.satuan
                from trans_obat
                INNER JOIN obat on obat.id_obat = trans_obat.obat_id
                INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
                INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
                INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
                WHERE trans_obat.tgl_transaksi >= '$mulai' and trans_obat.tgl_transaksi <= '$sampai' and obat.id_obat='$obat'
                    ";
            $result = $this->db->query( $sql );
            return $result->row();

        }
    }

    function get_count_obat () {
        if ( isset( $_GET['pemeriksaan'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $pemeriksaan = $this->input->get( 'pemeriksaan' );
            $sql = "Select count(obat_id)as obat_id
                    FROM trans_obat
                    INNER JOIN obat on obat.id_obat = trans_obat.obat_id
                    INNER JOIN pemeriksaan on pemeriksaan.id_periksa = trans_obat.id_periksa
                    INNER JOIN diagnosa ON diagnosa.id_diagnosa= pemeriksaan.diagnosa_id
                    INNER JOIN dokter on dokter.nip=pemeriksaan.id_dokter
                    INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
                    INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm 
                    WHERE pemeriksaan.id_periksa='$pemeriksaan' AND tgl_transaksi='$mulai'

                    ";
            $result = $this->db->query( $sql );
            return $result->row();

        }
    }

    function get_sum() {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['obat'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $obat = $this->input->get( 'obat' );

            $this->db->select_sum( 'jumlah_obat', 'jumlah' );
            $this->db->join( 'obat' );
            $this->db->join( 'resep' );
            $this->db->from( 'trans_obat' );
            //$this->db->where( "trans_obat.tgl_transaksi >= '$mulai' and trans_obat.tgl_transaksi <= '$sampai' and obat.id_obat='$obat'" );
            return $this->db->get( '' )->row();
        }
    }

    function insert_data( $data, $table ) {
        $this->db->insert( $table, $data );
    }
    //untuk mengeit / mengambil data tertentu data

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }
    //fungsi untuk mengubah data di database

    public function get_where( $table, $where ) {
        $query = $this->db->get_where( $table, $where );

        if ( $query->num_rows() > 1 ) {
            return $query->result();
        } else {
            return $query->row();
        }
    }

    //fungsi untuk menghapus data

    function sum_data( $jumkurang, $id_obat ) {
        $obat = $this->db->query( "select * from obat where id_obat='{$id_obat}' " )->result();
        $obat[0]->stok = $obat[0]->stok - $jumkurang;
        //ini jika stok obat kurang atau habis dari jlh yang akan dimasukkan maka tidak bisa input obat
        if ( $obat[0]->stok <0 ) return false;
        //jika stok masih ada maka data yang ada di obat diupdate
        $this->db->query( "update obat set stok='{$obat[0]->stok}' where id_obat='{$id_obat}'" );
        return true;

    }

    function jlh_trans() {
        $query = $this->db->get( 'trans_obat' );
        if ( $query->num_row()>0 ) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

    function delete_data( $where, $table ) {

        $this->db->delete( $table, $where );

    }

    function getAutoNumber( $table, $field, $pref, $length, $where = '' ) {
        $ci = &get_instance();
        $query = "SELECT IFNULL(MAX(CONVERT(MID($field," . ( strlen( $pref ) + 1 ) . ',' . ( $length - strlen( $pref ) ) . "),UNSIGNED INTEGER)),0)+1 AS NOMOR FROM $table WHERE LEFT($field," . ( strlen( $pref ) ) . ")='$pref' $where";
        $result = $ci->db->query( $query )->row();
        $zero = '';
        $num = $length - strlen( $pref ) - strlen( $result->NOMOR );
        for ( $i = 0; $i < $num; $i++ ) {
            $zero = $zero . '0';
        }
        return $pref . $zero . $result->NOMOR;
    }
}
?>