<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/CPasien/' ?>">
                Pasien
            </a>
            <small>/Edit Data Pasien</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Admin/Cpasien'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Pasien Pasien</h3>
            </div>
            <div class="box-body">
                <?php foreach($pasien as $psn){ ?>
                <form method="post" action="<?php echo base_url().'Admin/Cpasien/update'; ?>">
                    
                    <div class="form-group">
                        <label class="font-weight-bold" for="no_rm">No MR</label>
                        <input type="text" class="form-control" name="no_rm" value="<?php echo $psn->no_rm; ?>"placeholder="Masukkan No RM">
                        <small class="form-text text-danger"><?php echo form_error('no_rm');?></small>

                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold" for="nama_pasien">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_pasien"
                            value="<?php echo $psn->nama_pasien; ?>" placeholder="Masukkan Nama Lengkap"
                            required="required">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold" for="kartu_keluarga">No KK</label>
                        <select name="kartu_keluarga" class="form-control" value="<?php echo $psn->no_kk; ?>">
                            <option value="">- Pilih KK</option>
                            <?php foreach($kartu_keluarga as $kk){ ?>
                            <option value="<?php echo $kk->no_kk; ?>" <?=$kk->no_kk==$psn->no_kk? "selected": null ?>>
                                <?php echo $kk->no_kk. ' | ' .$kk->nama_kk. ' | ' .$kk->alamat; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <!-- <div class="form-group">
                        <label class="font-weight-bold" for="no_kk">Nomor kk</label>
                        <input type="text" class="form-control" name="no_kk" value="<?php echo $psn->no_kk; ?>"
                            placeholder="Masukkan No KK" required="required">
                    </div> -->
                    <div class="form-group">
                        <label class="font-weight-bold" for="nik">NIK</label>
                        <input type="text" class="form-control" name="nik" value="<?php echo $psn->nik; ?>"
                            placeholder="Masukkan Nik" required="required">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold" for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" class="form-control" name="tempat_lahir"
                            value="<?php echo $psn->tempat_lahir; ?>" placeholder="Masukkan tempat lahir"
                            required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="tgl_lahir">Tanggal Lahir</label>
                        <input type="date" class="form-control" name="tgl_lahir" value="<?php echo $psn->tgl_lahir; ?>"
                            placeholder="Masukkan tanggal lahir" required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="jk">Jenis Kelamin</label>
                        <select class="form-control" id="jk" name="jk" required="required">

                            <option value="">- Pilih Level -</option>

                            <option <?php if($psn->jk == "Laki-laki"){echo"selected='selected'";}?> value="Laki-laki">
                                Laki-laki</option>

                            <option <?php if($psn->jk=="Perempuan"){echo"selected='selected'";}?>value="Perempuan">
                                Perempuan</option>

                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="umur">Umur</label>
                        <input type="number" class="form-control" name="umur" value="<?php echo $psn->umur; ?>"
                            placeholder="Masukkan umur lahir" required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="berat_badan">Berat Badan</label>
                        <input type="number" class="form-control" name="berat_badan"
                            value="<?php echo $psn->berat_badan; ?>" placeholder="Masukkan berat badan "
                            required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="tinggi_badan">Tinggi Badan</label>
                        <input type="number" class="form-control" name="tinggi_badan"
                            value="<?php echo $psn->tinggi_badan; ?>" placeholder="Masukkan Berat badan"
                            required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="gol_darah">Golongan darah</label>
                        <select class="form-control" name="gol_darah" required="required">
                            <option value="">- Pilih Golongan darah -</option>
                            <option <?php if($psn->gol_darah == "A"){ echo "selected='selected'";} ?> value="A">A
                            </option>
                            <option <?php if($psn->gol_darah == "B"){ echo "selected='selected'";} ?> value="B">B
                            </option>
                            <option <?php if($psn->gol_darah == "AB"){ echo "selected='selected'";} ?> value="AB">AB
                            </option>
                            <option <?php if($psn->gol_darah == "O"){ echo "selected='selected'";} ?> value="O">O
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="agama">Agama</label>
                        <input type="text" class="form-control" name="agama" value="<?php echo $psn->agama; ?>"
                            placeholder="Masukkan Agama" required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="name">Alamat</label>
                        <textarea class="form-control" name="alamat" required="required"
                            placeholder="Alamat..."><?php echo $psn->alamat ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="pekerjaan">Pekerjaan</label>
                        <input type="text" class="form-control" name="pekerjaan" value="<?php echo $psn->pekerjaan; ?>"
                            placeholder="Masukkan pekerjaan" required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="jenis_kartu">Jenis Kartu</label>
                        <select class="form-control" name="jenis_kartu" required="required">
                            <option value="">- Pilih Jenis Kartu-</option>
                            <option <?php if($psn->jenis_kartu == "UMUM"){ echo "selected='selected'";} ?> value="UMUM">
                                UMUM
                            </option>
                            <option <?php if($psn->jenis_kartu == "BPJS"){ echo "selected='selected'";} ?> value="BPJS">
                                BPJS
                            </option>
                            <option <?php if($psn->jenis_kartu == "GRATIS"){ echo "selected='selected'";} ?>
                                value="GRATIS">GRATIS
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="no_hp">No HP</label>
                        <input type="text" class="form-control" name="no_hp" value="<?php echo $psn->no_hp; ?>"
                            placeholder="- jika tidak ada" required="required">
                    </div>

                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
                <?php } ?>
            </div>
        </div>
    </section>

</div>