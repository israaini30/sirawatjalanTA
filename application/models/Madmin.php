<?php

class madmin extends CI_Model {
    //Mengambil data Admin

    function getAdmin() {
        $query = $this->db->query( "
        select * from admin
        " );
        if ( $query->num_rows()>0 ) {
            return $query->result();
        }
    }

    function getId( $id ) {
        $where = array( 'id'=>$id );
        return $this->db->get_where( 'admin', $where );

    }

    function insert() {
        $username = $this->input->post( 'username' );
        $password = $this->input->post( 'password' );
        $data = array(
            'username'=>$username,
            'password'=>md5( $password )
        );
        $this->db->insert( 'admin', $data );
    }

    function update() {
        $id = $this->input->post( 'id' );
        $username = $this->input->post( 'username' );
        $password = $this->input->post( 'passsword' );
        $where = array(
            'id'=>$id
        );
        if ( $password == '' ) {
            $data = array(
                'username'=>$username
            );
            $where = array( 'id'=>$id );
            $this->db->where( $where );
            $this->db->update( 'admin', $data );

        } else {
            $data = array(
                'username'=>$username,
                'password'=>md5( $password )
            );
            $where = array( 'id'=>$id );
            $this->db->where( $where );
            $this->db->update( 'admin', $data );

        }

    }

    function delete( $id ) {
        $where = array( 'id'=>$id );
        $this->db->where( $where );
        $this->db->delete( 'admin' );

    }
}