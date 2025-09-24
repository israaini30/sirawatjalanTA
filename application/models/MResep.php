<?php

class Mresep extends CI_Model {
    function getResep() {
        $query = $this->db->query( "
        SELECT
                resep.id_resep,
                pemeriksaan.id_periksa,
                pemeriksaan.id_pendaftaran,
                dokter.nama_dokter,
                pendaftaran.tgl_kunjungan,
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.no_kk,
                pasien.umur,
                diagnosa.nama_diagnosa,
                resep.status_resep

            FROM resep
            INNER join pemeriksaan ON pemeriksaan.id_periksa=resep.id_pemeriksaan
            INNER join pendaftaran ON pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
            INNER JOIN pasien ON pasien.no_rm=pendaftaran.no_rm
            INNER join diagnosa on diagnosa.id_diagnosa=pemeriksaan.diagnosa_id
            INNER JOIN dokter on dokter.nip=pemeriksaan.id_dokter
            ORDER BY resep.id_resep
        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getId( $id ) {
        $where = array( 'id_resep' => $id );
        return $this->db->get_where( 'resep', $where );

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
        $query = $this->db->query( "
        Select pemeriksaan.id_periksa,
        pendaftaran.id_daftar,
        pasien.no_rm,
        pasien.nama_pasien
        
                    FROM pemeriksaan
                    INNER join pendaftaran ON pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
                    INNER JOIN pasien ON pasien.no_rm=pendaftaran.no_rm
                    INNER join diagnosa on diagnosa.id_diagnosa=pemeriksaan.diagnosa_id
                    INNER JOIN dokter on dokter.nip=pemeriksaan.id_dokter
                    Where pemeriksaan.status='1'
                    ORDER BY pemeriksaan.id_periksa ASC
        " );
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

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }

}
?>