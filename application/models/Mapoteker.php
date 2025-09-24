<?php

class Mapoteker extends CI_Model {

    function getApoteker() {
        $query = $this->db->query( 'SELECT * from apoteker' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }
    //untuk inert data

    function insert() {
        $nama = $this->input->post( 'nama' );
        $username = $this->input->post( 'username' );
        $password = $this->input->post( 'password' );
        $no_hp = $this->input->post( 'no_hp' );

        $data = array(
            'nama'=>$nama,
            'username'=>$username,
            'password' => md5( $password ),
            'no_hp'=>$no_hp
        );
        $this->db->insert( 'apoteker', $data );
    }

    function getId( $id ) {
        $where = array( 'id' => $id );
        return $this->db->get_where( 'apoteker', $where );

    }

    function update() {
        $id = $this->input->post( 'id' );
        $nama = $this->input->post( 'nama' );
        $username = $this->input->post( 'username' );
        $password = $this->input->post( 'password' );
        $no_hp = $this->input->post( 'no_hp' );

        $where = array(
            'id' => $id
        );

        // cek apakah form password di isi atau tidak
        if ( $password == '' ) {
            $data = array(
                'nama'=>$nama,
                'username'=>$username,
                'no_hp'=>$no_hp
            );

            // update data ke database

            $where = array( 'id' => $id );
            $this->db->where( $where );
            $this->db->update( 'apoteker', $data );
        } else {
            $data = array(
                'nama' => $nama,
                'username' => $username,
                'password' => md5( $password ),
                'no_hp'=>$no_hp,
            );

            // update data ke database
            $where = array( 'id' => $id );
            $this->db->where( $where );
            $this->db->update( 'apoteker', $data );
        }
    }

    function delete( $id ) {
        $where = array( 'id' => $id );
        $this->db->where( $where );
        $this->db->delete( 'apoteker' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }

}
?>