<?php

class Mdiagnosa extends CI_Model {
    function getDiagnosa() {
        $query = $this->db->query( 'SELECT * from diagnosa' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }
    //untuk insert data

    function getId( $id ) {
        $where = array( 'id_diagnosa' => $id );
        return $this->db->get_where( 'diagnosa', $where );

    }

    function insert() {
        $nama = $this->input->post( 'nama_diagnosa' );
        $data = array(
            'nama_diagnosa'=>$nama
        );
        $this->db->insert( 'diagnosa', $data );
    }

    function update() {
        $id = $this->input->post( 'id_diagnosa' );
        $nama_diagnosa = $this->input->post( 'nama_diagnosa' );

        $where = array(
            'id_diagnosa'=>$id
        );
        $data = array(
            'nama_diagnosa'=>$nama_diagnosa
        );
        $this->db->where( $where );
        $this->db->update( 'diagnosa', $data );
    }

    function delete( $id ) {
        $where = array( 'id_diagnosa' => $id );
        $this->db->where( $where );
        $this->db->delete( 'diagnosa' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }

}
?>