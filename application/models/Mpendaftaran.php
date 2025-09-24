<?php

class Mpendaftaran extends CI_Model {
    function getPendaftaran() {
        $query = $this->db->query( 'select * from pendaftaran,pasien,poliklinik,petugas where pendaftaran.no_rm=pasien.no_rm  and pendaftaran.id_poli=poliklinik.id_poli and pendaftaran.id_petugas=petugas.id order by id_daftar desc' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getPasien() {
        $query = $this->db->query( 'SELECT *from
        pasien' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getPoliklinik() {
        $query = $this->db->query( 'SELECT * from poliklinik' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getPetugas() {
        $query = $this->db->query( 'SELECT * from petugas' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    //untuk insert data

    function insert() {
        $pasien = $this->input->post( 'pasien' );
        $poliklinik = $this->input->post( 'poliklinik' );
        $tgl_kunjungan = $this->input->post( 'tgl_kunjungan' );
        $keluhan = $this->input->post( 'keluhan' );
        $pembayaran = $this->input->post( 'pembayaran' );
        $petugas = $this->input->post( 'petugas' );
        $data = array(
            'id_daftar'=>$this->Mpendaftaran->getAutoNumber( 'pendaftaran', 'id_daftar', 'DF.', 8 ),
            'no_rm' => $pasien,
            'id_poli' => $poliklinik,
            'tgl_kunjungan' => $tgl_kunjungan,
            'keluhan' => $keluhan,
            'pembayaran'=>$pembayaran,
            'id_petugas'=>$petugas,
            'pendaftaran_status'=>1
        );
        $this->db->insert( 'pendaftaran', $data );

    }

    function getId( $id ) {
        $where = array( 'id_daftar' => $id );
        return $this->db->get_where( 'pendaftaran', $where );

    }

    function update() {
        $id = $this->input->post( 'id_daftar' );
        $pasien = $this->input->post( 'pasien' );
        $poliklinik = $this->input->post( 'poliklinik' );
        $tgl_kunjungan = $this->input->post( 'tgl_kunjungan' );
        $keluhan = $this->input->post( 'keluhan' );
        $pembayaran = $this->input->post( 'pembayaran' );
        $petugas = $this->input->post( 'petugas' );
        $pendaftaran_status = $this->input->post( 'pendaftaran_status' );

        $where = array(
            'id_daftar' => $id
        );

        $data = array(
            'no_rm' => $pasien,
            'id_poli' => $poliklinik,
            'tgl_kunjungan' =>$tgl_kunjungan,
            'keluhan' => $keluhan,
            'pembayaran'=>$pembayaran,
            'id_petugas'=>$petugas,
            'pendaftaran_status'=>$pendaftaran_status
        );

        $this->db->where( $where );
        $this->db->update( 'pendaftaran', $data );
    }

    function delete( $id ) {
        $where = array( 'id_daftar' => $id );
        $this->db->where( $where );
        $this->db->delete( 'pendaftaran' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }

    function get_sum_bayar () {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            //mengambil tgl
            $sql =  "
            select  sum(pembayaran)AS pembayaran 
            from pendaftaran,pasien,poliklinik,petugas
            where pendaftaran.no_rm=pasien.no_rm 
            and pendaftaran.id_poli=poliklinik.id_poli 
            and pendaftaran.id_petugas=petugas.id
            and date(tgl_kunjungan)>= '$mulai' and date(tgl_kunjungan)<='$sampai'";
            $result = $this->db->query( $sql );
            return $result->row();
        }
    }

    function get_count_pendaftaran () {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            //mengambil tgl
            $sql =  "
            select  COUNT(id_daftar)AS id_daftar 
            from pendaftaran,pasien,poliklinik,petugas
            where pendaftaran.no_rm=pasien.no_rm 
            and pendaftaran.id_poli=poliklinik.id_poli 
            and pendaftaran.id_petugas=petugas.id
            and date(tgl_kunjungan)>= '$mulai' and date(tgl_kunjungan)<='$sampai'";
            $result = $this->db->query( $sql );
            return $result->row();
        }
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