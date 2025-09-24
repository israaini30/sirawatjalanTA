<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Cpasien extends CI_Controller {
    function __construct() {
        parent ::__construct();
        $this->load->model( 'Mpasien' );
        $this->load->library( 'form_validation' );

    }

    //CRUD PASIEN

    function index() {
        $data['pasien'] = $this->Mpasien->getPasien();
        $data['jadwal'] = $this->Mpasien->getJadwal();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpasien/index', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function tambah() {
        $data['kartu_keluarga'] = $this->Mpasien->getKaka();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpasien/tambah', $data );
        $this->load->view( 'admin/v_footer' );

    }

    function tambah_aksi() {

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
        $sql = $this->db->query( "select * from pasien where no_rm='$no_rm'" );
        $cek_kk = $sql->num_rows();
        $this->form_validation->set_rules( 'no_rm', 'No rm', 'required|is_unique[pasien.no_rm]' );
        if ( $cek_kk>0  && $this->form_validation->run() == FALSE ) {
            $data['kartu_keluarga'] = $this->Mpasien->getKaka();
            $this->load->view( 'admin/v_header' );
            $this->load->view( 'admin/Vpasien/tambah', $data );
            $this->load->view( 'admin/v_footer' );
        } else {
            $this->Mpasien->insert_data( $data, 'pasien' );
            $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di tambahkan</div>' );
            redirect( base_url().'Admin/Cpasien' );
        }
    }

    function edit( $id ) {
        $data['kartu_keluarga'] = $this->Mpasien->getKaka();
        $data['pasien'] = $this->Mpasien->getId( $id )->result();
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpasien/edit', $data );
        $this->load->view( 'admin/v_footer' );

    }

    function update() {

        // update data ke database
        $this->Mpasien->update();
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di ubah</div>' );

        // mengalihkan halaman ke halaman data pasien
        redirect( base_url().'Admin/Cpasien' );
    }

    public function detail( $id ) {
        $data['pasien'] = $this->Mpasien->getId( $id )->result();

        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpasien/detail', $data );
        $this->load->view( 'admin/v_footer' );
    }

    public function rekmed( $id ) {
        $data['pasien'] = $this->Mpasien->getId( $id )->result();
        $datarm = $this->db->query( "
            SELECT                
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.alamat,
                pemeriksaan.tgl_periksa,
                pemeriksaan.anamnesa,
                diagnosa.nama_diagnosa,
                obat.nama_obat,
                obat.satuan

            FROM pasien
            LEFT join pendaftaran ON pendaftaran.no_rm=pasien.no_rm
            LEFT JOIN pemeriksaan on pemeriksaan.id_pendaftaran=pendaftaran.id_daftar
            LEFT JOIN trans_obat ON trans_obat.id_periksa=pemeriksaan.id_periksa
            LEFT JOIN obat ON obat.id_obat=trans_obat.obat_id
            LEFT JOIN diagnosa on diagnosa.id_diagnosa=pemeriksaan.diagnosa_id
            WHERE pasien.no_rm='{$id}'
            GROUP BY pemeriksaan.tgl_periksa
            ORDER BY pemeriksaan.tgl_periksa DESC 
        " )->result();

        $data['rekamedik'] = [];
        foreach ( $datarm as $key => $value ) {
            $data['rekamedik'][$key] = $value;
            $dataObat = $this->db->query( "
                    SELECT
                        obat.nama_obat,
                        obat.satuan
                    FROM pasien
                    LEFT join pendaftaran ON pendaftaran.no_rm=pasien.no_rm
                    LEFT JOIN pemeriksaan on pemeriksaan.id_pendaftaran=pendaftaran.id_daftar
                    LEFT JOIN trans_obat ON trans_obat.id_periksa=pemeriksaan.id_periksa
                    LEFT JOIN obat ON obat.id_obat=trans_obat.obat_id
                    LEFT JOIN diagnosa on diagnosa.id_diagnosa=pemeriksaan.diagnosa_id
                    WHERE pasien.no_rm='{$id}' and pemeriksaan.tgl_periksa='{$value->tgl_periksa}'
                    GROUP BY obat.nama_obat, pemeriksaan.tgl_periksa
                    ORDER BY pemeriksaan.tgl_periksa DESC
            " )->result();
            $namaObat = '' ;
            foreach ( $dataObat as $keyObat => $valObat ) {
                $namaObat .= ','.$valObat->nama_obat  ;
            }
            $data['rekamedik'][$key]->nama_obat = $namaObat;
        }
        $this->load->view( 'admin/v_header' );
        $this->load->view( 'admin/Vpasien/rekmed', $data );
        $this->load->view( 'admin/v_footer' );
    }

    function hapus( $id ) {
        // menghapus data pasien dari database sesuai id
        $this->Mpasien->delete( $id );
        $this->session->set_flashdata( 'ReturnCode', '<div class=\'alert alert-success\' id=\'alert\'><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><i class=\'fa fa-info-circle\' style=\'margin-right: 5px\'></i> Data berhasil di hapus</div>' );

        // mengalihkan halaman ke halaman data pasien
        redirect( base_url().'Admin/Cpasien' );
    }

    function pasien_kartu( $id ) {
        $data['pasien'] = $this->Mpasien->getId( $id )->result();

        $this->load->view( 'admin/Vpasien/kartu', $data );

    }

    function daftarRm() {
        $data['pasien'] = $this->Mpasien->getNoRm();
        $this->load->view( 'admin/Vpasien/kartuRm', $data );

    }

    public function kartuRm( $id ) {
        $data['pasien'] = $this->Mpasien->getId( $id )->result();
        $data['psn'] = $this->Mpasien->getPasien();

        $datarm = $this->db->query( "
            SELECT                
                pasien.no_rm,
             
                pasien.nik,
                pasien.no_hp,
                pasien.nama_pasien,
                pasien.alamat,
                pemeriksaan.tgl_periksa,
                pemeriksaan.anamnesa,
                pemeriksaan.ket,
                pemeriksaan.terapi,
                diagnosa.nama_diagnosa,
                obat.nama_obat,
                obat.satuan

            FROM pasien
            LEFT JOIN kartu_keluarga on kartu_keluarga.no_kk=pasien.no_kk
            LEFT join pendaftaran ON pendaftaran.no_rm=pasien.no_rm
            LEFT JOIN pemeriksaan on pemeriksaan.id_pendaftaran=pendaftaran.id_daftar
            LEFT JOIN trans_obat ON trans_obat.id_periksa=pemeriksaan.id_periksa
            LEFT JOIN obat ON obat.id_obat=trans_obat.obat_id
            LEFT JOIN diagnosa on diagnosa.id_diagnosa=pemeriksaan.diagnosa_id
            WHERE pasien.no_rm='{$id}'
            GROUP BY pemeriksaan.tgl_periksa
            ORDER BY pemeriksaan.tgl_periksa DESC 
        " )->result();

        $data['rekamedik'] = [];
        foreach ( $datarm as $key => $value ) {
            $data['rekamedik'][$key] = $value;
            $dataObat = $this->db->query( "
                    SELECT
                        obat.nama_obat,
                        obat.satuan
                    FROM pasien
                    LEFT JOIN kartu_keluarga on kartu_keluarga.no_kk=pasien.no_kk
                    LEFT join pendaftaran ON pendaftaran.no_rm=pasien.no_rm
                    LEFT JOIN pemeriksaan on pemeriksaan.id_pendaftaran=pendaftaran.id_daftar
                    LEFT JOIN trans_obat ON trans_obat.id_periksa=pemeriksaan.id_periksa
                    LEFT JOIN obat ON obat.id_obat=trans_obat.obat_id
                    LEFT JOIN diagnosa on diagnosa.id_diagnosa=pemeriksaan.diagnosa_id
                    WHERE pasien.no_rm='{$id}' and pemeriksaan.tgl_periksa='{$value->tgl_periksa}'
                    GROUP BY obat.nama_obat, pemeriksaan.tgl_periksa
                    ORDER BY pemeriksaan.tgl_periksa DESC
            " )->result();
            $namaObat = '' ;
            foreach ( $dataObat as $keyObat => $valObat ) {
                $namaObat .= $valObat->nama_obat.','  ;
            }
            $data['rekamedik'][$key]->nama_obat = $namaObat;
        }
        $this->load->view( 'admin/Vpasien/kartuRm', $data );
    }

    //END CRUD PASIEN

}