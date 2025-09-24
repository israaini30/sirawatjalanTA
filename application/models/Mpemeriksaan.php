<?php

class Mpemeriksaan extends CI_Model {
    function getPemeriksaan() {
        $query = $this->db->query( "
        select 
            pendaftaran.no_rm,
            pemeriksaan.id_periksa,
            pendaftaran.id_daftar, 
            pasien.nama_pasien,
            pemeriksaan.tgl_periksa,
            pemeriksaan.tensi,
            pemeriksaan.anamnesa,
            pemeriksaan.terapi,
            pemeriksaan.tindakan,
            pemeriksaan.ket,
            pemeriksaan.status,
            dokter.nama_dokter,
            dokter.spesialis,
            diagnosa.nama_diagnosa
        from pemeriksaan
        LEFT JOIN pendaftaran ON pendaftaran.id_daftar = pemeriksaan.id_pendaftaran
        LEFT JOIN pasien ON pasien.no_rm = pendaftaran.no_rm
        LEFT JOIN diagnosa ON diagnosa.id_diagnosa = pemeriksaan.diagnosa_id
        LEFT JOIN dokter ON dokter.nip = pemeriksaan.id_dokter
        ORDER BY pemeriksaan.id_periksa DESC
        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function get_data( $table ) {
        return $this->db->get( $table );
    }

    function getPendaftaran() {
        $query = $this->db->query( "
        SELECT 
            pendaftaran.id_daftar,
            pendaftaran.tgl_kunjungan,
            pasien.nama_pasien,
            pendaftaran.no_rm,
            pendaftaran.keluhan,
            poliklinik.nama_poli

        from pendaftaran 
        INNER JOIN poliklinik ON poliklinik.id_poli=pendaftaran.id_poli
        INNER JOIN pasien ON pasien.no_rm= pendaftaran.no_rm
        where pendaftaran_status=1
        ORDER BY pendaftaran.id_daftar ASC
        " );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getPoliklinik() {
        $query = $this->db->query( 'SELECT * from poliklinik' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getId( $id ) {
        $where = array( 'id_periksa' => $id );
        return $this->db->get_where( 'pemeriksaan', $where );

    }

    function getPendaftarann() {
        $query = $this->db->query( 'SELECT * from pendaftaran' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function getDokter() {
        $query = $this->db->query( 'SELECT * from dokter' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    function selesai_periksa() {
        $sql = "UPDATE pemeriksaan SET status = 4 WHERE status=1
                    ";
        $sql = $this->db->query( $sql );

    }

    function getDiagnosa() {
        $query = $this->db->query( 'SELECT * from diagnosa' );
        if ( $query->num_rows() > 0 ) {
            return $query->result();
        }

    }

    //untuk insert data

    function update_data( $where, $data, $table ) {
        $this->db->where( $where );
        $this->db->update( $table, $data );
    }

    function insert() {
        $daftar = $this->input->post( 'daftar' );
        $tgl_periksa =  $this->input->post( 'tgl_periksa' );
        $tensi = $this->input->post( 'tensi' );
        $anamnesa = $this->input->post( 'anamnesa' );
        $diagnosa = $this->input->post( 'diagnosa' );
        $terapi = $this->input->post( 'terapi' );
        $tindakan = $this->input->post( 'tindakan' );
        $ket = $this->input->post( 'ket' );
        $status = $this->input->post( 'status' );
        $dokter = $this->input->post( 'dokter' );

        $data = array(
            'id_pendaftaran'=>$daftar,
            'tgl_periksa'=>$tgl_periksa,
            'tensi'=>$tensi,
            'anamnesa'=>$anamnesa,
            'diagnosa_id'=>$diagnosa,
            'terapi'=>$terapi,
            'tindakan'=>$tindakan,
            'ket'=>$ket,
            'status'=>$status,
            'id_dokter'=>$dokter

        );
        $this->db->insert( 'pemeriksaan', $data );
        $x = array(
            'id_daftar'=>$daftar
        );
        $y = array(
            'pendaftaran_status'=>2
        );
        //ini untuk database
        $this->Mpemeriksaan->update_data( $x, $y, 'pendaftaran' );
    }

    function update() {
        $id = $this->input->post( 'id_periksa' );
        $daftar = $this->input->post( 'daftar' );
        $tgl_periksa = $this->input->post( 'tgl_periksa' );
        $tensi = $this->input->post( 'tensi' );
        $anamnesa = $this->input->post( 'anamnesa' );
        $dokter = $this->input->post( 'dokter' );
        $where = array(
            'id_periksa'=>$id
        );
        $data = array(
            'id_pendaftaran'=>$daftar,
            'tgl_periksa'=>$tgl_periksa,
            'tensi'=>$tensi,
            'anamnesa'=>$anamnesa,
            'id_dokter'=>$dokter
        );

        $this->db->where( $where );
        $this->db->update( 'pemeriksaan', $data );
    }

    function delete( $id ) {
        $where = array( 'id_periksa' => $id );
        $this->db->where( $where );
        $this->db->delete( 'pemeriksaan' );
    }

    function get_nama_obat () {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['obat'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $obat = $this->input->get( 'obat' );
            $sql = "Select obat.nama_obat,
                    obat.satuan
                from trans_obat
                INNER JOIN obat on obat.id_obat = trans_obat.obat_id
                INNER JOIN resep on resep.id_resep = trans_obat.resep_id
                INNER JOIN pemeriksaan on pemeriksaan.id_periksa = resep.id_pemeriksaan
                INNER JOIN pendaftaran on pendaftaran.id_daftar=pemeriksaan.id_pendaftaran
                INNER JOIN pasien on pasien.no_rm=pendaftaran.no_rm
                WHERE trans_obat.tgl_transaksi >= '$mulai' and trans_obat.tgl_transaksi <= '$sampai' and obat.id_obat='$obat'
                    ";
            $result = $this->db->query( $sql );
            return $result->row();

        }
    }

    function get_sum_count() {
        if ( isset( $_GET['tgl_mulai'] ) && isset( $_GET['tgl_sampai'] ) && isset( $_GET['poliklinik'] ) && isset( $_GET['jenis_kartu'] ) ) {
            $mulai = $this->input->get( 'tgl_mulai' );
            $sampai = $this->input->get( 'tgl_sampai' );
            $poliklinik = $this->input->get( 'poliklinik' );
            $jenis_kartu = $this->input->get( 'jenis_kartu' );

            $sql =  "
                select 
                poliklinik.id_poli,
                poliklinik.nama_poli,
                pasien.jenis_kartu,
                    count(id_periksa) as id_periksa ,
                    count(if(pasien.jk='Perempuan',pasien.jk,NULL)) as jk,
                    count(if(pasien.jk='Laki-laki',pasien.jk,NULL)) as jkl,
                    count(if(pemeriksaan.status='2',pemeriksaan.status,NULL)) as status
                from pemeriksaan
                INNER JOIN pendaftaran ON pendaftaran.id_daftar = pemeriksaan.id_pendaftaran
                INNER JOIN poliklinik ON poliklinik.id_poli = pendaftaran.id_poli
                INNER JOIN pasien ON pasien.no_rm = pendaftaran.no_rm
                INNER JOIN diagnosa ON diagnosa.id_diagnosa = pemeriksaan.diagnosa_id
                INNER JOIN dokter ON dokter.nip = pemeriksaan.id_dokter
                WHERE pemeriksaan.tgl_periksa >='$mulai' and pemeriksaan.tgl_periksa <='$sampai' and poliklinik.id_poli = '$poliklinik' and pasien.jenis_kartu='$jenis_kartu'
      
            ";
            $result = $this->db->query( $sql );
            return $result->row();

        }
    }

}
?>