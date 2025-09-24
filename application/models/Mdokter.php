<?php

class Mdokter extends CI_Model {
    function getDokter() {
        $query = $this->db->query( 'SELECT * from dokter' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }
    //untuk insert data

    function getId( $id ) {
        $where = array( 'nip' => $id );
        return $this->db->get_where( 'dokter', $where );

    }

    function insert() {
        $nip = $this->input->post( 'nip' );
        $nama = $this->input->post( 'nama_dokter' );
        $spesialis = $this->input->post( 'spesialis' );
        $umur = $this->input->post( 'umur' );
        $jk = $this->input->post( 'jk' );
        $alamat = $this->input->post( 'alamat' );

        $data = array(
            'nip'=>$nip,
            'nama_dokter'=>$nama,
            'spesialis'=>$spesialis,
            'jk'=>$jk,
            'umur'=>$umur,
            'alamat'=>$alamat,
        );
        $this->db->insert( 'dokter', $data );
    }

    function update() {
        $id = $this->input->post( 'nip' );
        $nama = $this->input->post( 'nama_dokter' );
        $spesialis = $this->input->post( 'spesialis' );
        $umur = $this->input->post( 'umur' );
        $jk = $this->input->post( 'jk' );
        $alamat = $this->input->post( 'alamat' );

        $where = array(
            'nip' => $id
        );

        $data = array(
            'nama_dokter'=>$nama,
            'spesialis'=>$spesialis,
            'umur'=>$umur,
            'jk'=>$jk,
            'alamat'=>$alamat
        );
        $this->db->where( $where );
        $this->db->update( 'dokter', $data );
    }

    function delete( $id ) {
        $where = array( 'nip' => $id );
        $this->db->where( $where );
        $this->db->delete( 'dokter' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }
}
?>