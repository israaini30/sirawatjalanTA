<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/CPasien/' ?>">
                Pasien
            </a>
            <small>/Tambah Data Pasien</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Cpasien'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Pasien</h3>
                    </div>
                    <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>
                        <form method="post" action="<?php echo base_url('Admin/Cpasien/tambah_aksi') ?>">
                            <div class="form-group">
                                <label class="font-weight-bold" for="no_rm">No MR</label>
                                <input type="text" class="form-control" name="no_rm" placeholder="Masukkan No RM">
                                <small class="form-text text-danger"><?php echo form_error('no_rm');?></small>

                            </div>


                            <div class="form-group">
                                <label class="font-weight-bold" for="kartu_keluarga">No KK</label>
                                <select name="kartu_keluarga" class="form-control">
                                    <option value="">- Pilih KK</option>
                                    <?php foreach($kartu_keluarga as $kk){ ?>
                                    <option value="<?php echo $kk->no_kk; ?>">
                                        <?php echo $kk->no_kk. ' | ' .$kk->nama_kk. ' | ' .$kk->alamat; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="nik">NIK</label>
                                <input type="text" class="form-control" name="nik" placeholder="Masukkan NIK"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="nama_pasien">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_pasien"
                                    placeholder="Masukkan Nama Lengkap" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir"
                                    placeholder="Masukkan tempat lahir" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="tgl_lahir">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tgl_lahir"
                                    placeholder="Masukkan tanggal lahir" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jk">Jenis Kelamin</label>
                                <select class="form-control" id="jk" name="jk" required="required">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="umur">Umur</label>
                                <input type="number" class="form-control" name="umur" placeholder="Masukkan umur lahir"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="berat_badan">Berat Badan</label>
                                <input type="number" class="form-control" name="berat_badan"
                                    placeholder="Masukkan berat badan " required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="tinggi_badan">Tinggi Badan</label>
                                <input type="number" class="form-control" name="tinggi_badan"
                                    placeholder="Masukkan Berat badan" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="gol_darah">Golongan darah</label>
                                <select class="form-control" id="gol_darah" name="gol_darah" required="required">
                                    <option value="-">-</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="AB">AB</option>
                                    <option value="O">O</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="agama">Agama</label>
                                <input type="text" class="form-control" name="agama" placeholder="Masukkan Agama"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="alamat">Alamat</label>
                                <textarea class="form-control" name="alamat" required="required"
                                    placeholder="Masukkan alamat"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="pekerjaan">Pekerjan</label>
                                <input type="text" class="form-control" name="pekerjaan"
                                    placeholder="Masukkan pekerjaan" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jenis_kartu">Jenis Kartu</label>
                                <select class="form-control" id="jenis_kartu" name="jenis_kartu" required="required">
                                    <option value="">--Pilih jenis kartu--</option>
                                    <option value="UMUM">UMUM</option>
                                    <option value="UMUM">BPJS</option>
                                    <option value="UMUM">GRATIS</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="no_hp">No HP</label>
                                <input type="text" class="form-control" name="no_hp" placeholder="no hp"
                                    required="required">
                                </select>
                            </div>


                            <div class="box-footer">
                                <input type="submit" class="btn btn-success" value="Simpan">
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </section>

</div>