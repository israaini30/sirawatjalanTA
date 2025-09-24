<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/Cpendaftaran/' ?>">
                Pendafataran Berobat Pasien
            </a>
            <small>/Tambah Data Pendaftaran Berobat Pasien</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Cpendaftaran'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Pendaftaran Berobat Pasien</h3>
                    </div>
                    <div class="box-body">

                        <form method="post" action="<?php echo base_url().'Admin/Cpendaftaran/tambah_aksi'; ?>">
                            <div class="form-group">
                                <label class="font-weight-bold" for="pasien">Pasien</label>
                                <select name="pasien" class="form-control">
                                    <option value="">- Pilih pasien</option>
                                    <?php foreach($pasien as $ps){ ?>
                                    <option value="<?php echo $ps->no_rm; ?>">
                                        <?php echo $ps->nama_pasien. ' | ' .$ps->no_rm. ' | ' .$ps->jenis_kartu; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="poliklinik">poliklinik</label>
                                <select name="poliklinik" class="form-control">
                                    <option value="">-Pilih poliklinik</option>
                                    <?php foreach($poliklinik as $pl){ ?>
                                    <option value="<?php echo $pl->id_poli; ?>"><?php echo  $pl->nama_poli; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="tgl_kunjungan">Tanggal Kunjungan</label>
                                <input type="date" class="form-control" name="tgl_kunjungan"
                                    value="<?php echo date('d-m-Y'); ?>" placeholder="Masukkan Tanggal "
                                    required="required" type="realpath_cache_size">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="keluhan">keluhan</label>
                                <textarea class="form-control" name="keluhan" required="required"
                                    placeholder="Masukkan keluhan"></textarea>
                            </div>

                            <!-- <div class="form-group">
                                <label class="font-weight-bold" for="pembayaran">Pembayaran</label>
                                <input type="number" class="form-control" name="pembayaran"
                                    placeholder="Masukkan pembayaran" required="required">
                            </div> -->
                            <div class="form-group">
                                <label class="font-weight-bold" for="pembayaran">Pembayaran</label>
                                <select class="form-control" id="pembayaran" name="pembayaran" required="required">
                                    <option value="0">0</option>
                                    <option value="5000">5000</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="petugas">petugas</label>
                                <select name="petugas" class="form-control">
                                    <option value="">- Pilih petugas</option>
                                    <?php foreach($petugas as $ptg){ ?>
                                    <option value="<?php echo $ptg->id; ?>"><?php echo  $ptg->nama; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <input type="submit" class="btn btn-primary" value="Simpan">
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </section>

</div>