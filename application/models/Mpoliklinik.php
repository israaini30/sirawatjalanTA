<?php

class Mpoliklinik extends CI_Model {
    function getPoliklinik() {
        $query = $this->db->query( 'SELECT * from poliklinik' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }
    //untuk inert data

    function insert() {
        $nama_poli = $this->input->post( 'nama_poli' );

        $data = array(
            'nama_poli'=>$nama_poli
        );
        $this->db->insert( 'poliklinik', $data );
    }

    function getId( $id ) {
        $where = array( 'id_poli' => $id );
        return $this->db->get_where( 'poliklinik', $where );

    }

    function update() {
        $id = $this->input->post( 'id_poli' );
        $nama_poli = $this->input->post( 'nama_poli' );

        $where = array(
            'id_poli' => $id
        );
        $data = array(
            'nama_poli' => $nama_poli
        );
        $this->db->where( $where );
        $this->db->update( 'poliklinik', $data );
    }

    function delete( $id ) {
        $where = array( 'id_poli' => $id );
        $this->db->where( $where );
        $this->db->delete( 'poliklinik' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }
}
?>