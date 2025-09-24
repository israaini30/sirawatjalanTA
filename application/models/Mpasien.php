<?php

class Mpasien extends CI_Model {

    function getPasien() {
        $query = $this->db->query( 'SELECT * from pasien' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getKaka() {
        $query = $this->db->query( 'select * from kartu_keluarga' );

        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getJadwal() {
        $query = $this->db->query( 'select * from jadwal,dokter where jadwal.id_dokter=nip order by id_jadwal desc' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getId( $id ) {
        $where = array( 'no_rm' => $id );
        return $this->db->get_where( 'pasien', $where );
    }

    function getObat( $id ) {
        $sql = "
                SELECT 
                    pasien.no_rm,
                    pasien.nama_pasien,
                    pasien.alamat,
                    pemeriksaan.tgl_periksa,
                    pemeriksaan.anamnesa,
                    pemeriksaan.diagnosa_id
                
                FROM pasien
                INNER join pendaftaran ON pendaftaran.no_rm=pasien.no_rm
                INNER JOIN pemeriksaan on pemeriksaan.id_pendaftaran=pendaftaran.id_daftar
                WHERE pasien.no_rm='$id'
                    ";
        $result = $this->db->query( $sql );
        return $result->row();

    }

    //untuk insert data

    function insert_data( $data, $table ) {
        $this->db->insert( $table, $data );
    }

    function insert() {
        $no_rm = $this->input->post( 'no_rm' );
        $kartu_keluarga = $this->input->post( 'kartu_keluarga' );
        $nik = $this->input->post( 'nik' );
        $nama_pasien = $this->input->post( 'nama_pasien' );
        $tempat_lahir = $this->input->post( 'tempat_lahir' );
        $tgl_lahir = $this->input->post( 'tgl_lahir' );
        $jk = $this->input->post( 'jk' );
        $umur = $this->input->post( 'umur' );
        $tinggi_badan = $this->input->post( 'tinggi_badan' );
        $berat_badan = $this->input->post( 'berat_badan' );
        $gol_darah = $this->input->post( 'gol_darah' );
        $agama = $this->input->post( 'agama' );
        $alamat = $this->input->post( 'alamat' );
        $pekerjaan = $this->input->post( 'pekerjaan' );
        $jenis_kartu = $this->input->post( 'jenis_kartu' );
        $no_hp = $this->input->post( 'no_hp' );

        $data = array(
            'no_rm'=>$no_rm,
            'no_kk'=>$kartu_keluarga,
            'nik'=>$nik,
            'nama_pasien'=>$nama_pasien,
            'tempat_lahir'=>$tempat_lahir,
            'tgl_lahir'=>$tgl_lahir,
            'jk'=>$jk,
            'umur'=>$umur,
            'tinggi_badan'=>$tinggi_badan,
            'berat_badan'=>$berat_badan,
            'gol_darah'=>$gol_darah,
            'agama'=>$agama,
            'alamat'=>$alamat,
            'pekerjaan'=>$pekerjaan,
            'jenis_kartu'=>$jenis_kartu,
            'no_hp'=>$no_hp

        );
        $this->db->insert( 'pasien', $data );
    }

    function update() {
        $id = $this->input->post( 'no_rm' );
        $kartu_keluarga = $this->input->post( 'kartu_keluarga' );
        $nik = $this->input->post( 'nik' );
        $nama_pasien = $this->input->post( 'nama_pasien' );
        $tempat_lahir = $this->input->post( 'tempat_lahir' );
        $tgl_lahir = $this->input->post( 'tgl_lahir' );
        $jk = $this->input->post( 'jk' );
        $umur = $this->input->post( 'umur' );
        $tinggi_badan = $this->input->post( 'tinggi_badan' );
        $berat_badan = $this->input->post( 'berat_badan' );
        $gol_darah = $this->input->post( 'gol_darah' );
        $agama = $this->input->post( 'agama' );
        $alamat = $this->input->post( 'alamat' );
        $pekerjaan = $this->input->post( 'pekerjaan' );
        $jenis_kartu = $this->input->post( 'jenis_kartu' );
        $no_hp = $this->input->post( 'no_hp' );

        $where = array(
            'no_rm' => $id
        );

        $data = array(
            'no_kk'=>$kartu_keluarga,
            'nik'=>$nik,
            'nama_pasien'=>$nama_pasien,
            'tempat_lahir'=>$tempat_lahir,
            'tgl_lahir'=>$tgl_lahir,
            'jk'=>$jk,
            'umur'=>$umur,
            'tinggi_badan'=>$tinggi_badan,
            'berat_badan'=>$berat_badan,
            'gol_darah'=>$gol_darah,
            'agama'=>$agama,
            'alamat'=>$alamat,
            'pekerjaan'=>$pekerjaan,
            'jenis_kartu'=>$jenis_kartu,
            'no_hp'=>$no_hp

        );

        $this->db->where( $where );
        $this->db->update( 'pasien', $data );
    }

    function delete( $id ) {
        $where = array( 'no_rm' => $id );
        $this->db->where( $where );
        $this->db->delete( 'pasien' );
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

    function getNoRm() {
        $sql = "SELECT no_rm,nama_pasien from pasien
            ";
        $result = $this->db->query( $sql );
        return $result->row();

    }
}
?>