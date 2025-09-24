<?php

class Mobat extends CI_Model {
    function getObat() {
        $query = $this->db->query( 'SELECT * from obat' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }
    //untuk insert data

    function insert() {
        $nama_obat = $this->input->post( 'nama_obat' );
        $satuan = $this->input->post( 'satuan' );
        $stok = $this->input->post( 'stok' );
        $kadarluarsa = $this->input->post( 'kadarluarsa' );

        $data = array(
            'id_obat'=>$this->Mobat->getAutoNumber( 'obat', 'id_obat', 'OBAT', 8 ),
            'nama_obat'=>$nama_obat,
            'satuan'=>$satuan,
            'stok'=>$stok,
            'kadarluarsa'=>$kadarluarsa
        );
        $this->db->insert( 'obat', $data );
    }

    function getId( $id ) {
        $where = array( 'id_obat' => $id );
        return $this->db->get_where( 'obat', $where );

    }

    function update() {
        $id = $this->input->post( 'id_obat' );
        $nama_obat = $this->input->post( 'nama_obat' );
        $satuan = $this->input->post( 'satuan' );
        $stok = $this->input->post( 'stok' );
        $kadarluarsa = $this->input->post( 'kadarluarsa' );

        $where = array(
            'id_obat' => $id
        );

        $data = array(
            'nama_obat'=>$nama_obat,
            'satuan'=>$satuan,
            'stok'=>$stok,
            'kadarluarsa'=>$kadarluarsa
        );
        $this->db->where( $where );
        $this->db->update( 'obat', $data );
    }

    function delete( $id ) {
        $where = array( 'id_obat' => $id );
        $this->db->where( $where );
        $this->db->delete( 'obat' );
    }

    function edit_data( $where, $table ) {
        return $this->db->get_where( $table, $where );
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