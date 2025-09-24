<?php

class Mjadwal extends CI_Model {

    function getJadwal() {
        $query = $this->db->query( 'select * from jadwal,dokter where jadwal.id_dokter=nip order by id_jadwal desc' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getDokter() {
        $query = $this->db->query( 'select * from dokter' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getId( $id ) {
        $where = array( 'id_jadwal' => $id );
        return $this->db->get_where( 'jadwal', $where );

    }
    //untuk insert data

    function insert() {
        $dokter = $this->input->post( 'dokter' );
        $hari = $this->input->post( 'hari' );
        $jam_awal = $this->input->post( 'jam_awal' );
        $jam_akhir = $this->input->post( 'jam_akhir' );
        $ket = $this->input->post( 'ket' );

        $data = array(
            'id_dokter' => $dokter,
            'hari' => $hari,
            'jam_awal' => $jam_awal,
            'jam_akhir' => $jam_akhir,
            'ket'=>$ket
        );
        $this->db->insert( 'jadwal', $data );
    }

    function update() {
        $id = $this->input->post( 'id_jadwal' );
        $dokter = $this->input->post( 'dokter' );
        $hari = $this->input->post( 'hari' );
        $jam_awal = $this->input->post( 'jam_awal' );
        $jam_akhir = $this->input->post( 'jam_akhir' );
        $ket = $this->input->post( 'ket' );

        $where = array(
            'id_jadwal' => $id
        );

        $data = array(
            'id_dokter'=>$dokter,
            'hari'=>$hari,
            'jam_awal'=>$jam_awal,
            'jam_akhir'=>$jam_akhir,
            'ket'=>$ket
        );
        $this->db->where( $where );
        $this->db->update( 'jadwal', $data );
    }

    function delete( $id ) {
        $where = array( 'id_jadwal' => $id );
        $this->db->where( $where );
        $this->db->delete( 'jadwal' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }

}
?>