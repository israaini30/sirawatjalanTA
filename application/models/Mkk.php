<?php

class Mkk extends CI_Model {
    function getKk() {
        $query = $this->db->query( 'SELECT * from kartu_keluarga' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    //untuk inert data

    function insert_data( $data, $table ) {
        $this->db->insert( $table, $data );
    }

    function insert() {
        $no_kk = $this->input->post( 'no_kk' );
        $nama_kk = $this->input->post( 'nama_kk' );
        $alamat = $this->input->post( 'alamat' );

        $data = array(
            'no_kk'=>$no_kk,
            'nama_kk'=>$nama_kk,
            'alamat'=>$alamat
        );
        $sql = $this->db->query( "select * from kartu_keluarga where no_kk='$no_kk'" );
        $cek_nik = $sql->num_rows();
        if ( $cek_nik>0 ) {
            $this->session->set_flashdata( 'message', 'Nik sudah ada' );
        } else {
            $this->db->insert( 'kartu_keluarga', $data );
        }
    }

    function getId( $id ) {
        $where = array( 'no_kk' => $id );
        return $this->db->get_where( 'kartu_keluarga', $where );

    }

    function update() {
        $id = $this->input->post( 'no_kk' );
        $nama_kk = $this->input->post( 'nama_kk' );
        $alamat = $this->input->post( 'alamat' );
        $where = array(
            'no_kk' => $id
        );
        $data = array(
            'nama_kk' => $nama_kk,
            'alamat'=> $alamat
        );
        $this->db->where( $where );
        $this->db->update( 'kartu_keluarga', $data );
    }

    function delete( $id ) {
        $where = array( 'no_kk' => $id );
        $this->db->where( $where );
        $this->db->delete( 'kartu_keluarga' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }
}
?>