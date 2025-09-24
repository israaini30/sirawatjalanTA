<?php

class Mpetugas extends CI_Model {

    function getPetugas() {
        $query = $this->db->query( 'SELECT * from petugas' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }
    //untuk inert data

    function getId( $id ) {
        $where = array( 'id' => $id );
        return $this->db->get_where( 'petugas', $where );

    }

    function insert() {
        $nama = $this->input->post( 'nama' );
        $username = $this->input->post( 'username' );
        $password = $this->input->post( 'password' );
        $nip = $this->input->post( 'nip' );
        $jabatan = $this->input->post( 'jabatan' );
        $no_hp = $this->input->post( 'no_hp' );
        $jk = $this->input->post( 'jk' );
        $alamat = $this->input->post( 'alamat' );

        $data = array(
            'nama'=>$nama,
            'username'=>$username,
            'password' => md5( $password ),
            'nip'=>$nip,
            'jabatan'=>$jabatan,
            'no_hp'=>$no_hp,
            'jk'=>$jk,
            'alamat'=>$alamat
        );
        $this->db->insert( 'petugas', $data );
    }

    function update() {
        $id = $this->input->post( 'id' );
        $nama = $this->input->post( 'nama' );
        $username = $this->input->post( 'username' );
        $password = $this->input->post( 'password' );
        $nip = $this->input->post( 'nip' );
        $jabatan = $this->input->post( 'jabatan' );
        $no_hp = $this->input->post( 'no_hp' );
        $jk = $this->input->post( 'jk' );
        $alamat = $this->input->post( 'alamat' );

        $where = array(
            'id' => $id
        );

        // cek apakah form password di isi atau tidak
        if ( $password == '' ) {
            $data = array(
                'nama'=>$nama,
                'username'=>$username,
                'nip'=>$nip,
                'jabatan'=>$jabatan,
                'no_hp'=>$no_hp,
                'jk'=>$jk,
                'alamat'=>$alamat
            );

            // update data ke database

            $where = array( 'id' => $id );
            $this->db->where( $where );
            $this->db->update( 'petugas', $data );
        } else {
            $data = array(
                'nama' => $nama,
                'username' => $username,
                'password' => md5( $password ),
                'nip'=>$nip,
                'jabatan'=>$jabatan,
                'no_hp'=>$no_hp,
                'jk'=>$jk,
                'alamat'=>$alamat
            );

            // update data ke database
            $where = array( 'id' => $id );
            $this->db->where( $where );
            $this->db->update( 'petugas', $data );
        }
    }

    function delete( $id ) {
        $where = array( 'id' => $id );
        $this->db->where( $where );
        $this->db->delete( 'petugas' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
    }
    //fungsi untuk mengubah data di database

}
?>