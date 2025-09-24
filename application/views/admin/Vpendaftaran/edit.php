<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cpendaftaran/' ?>">
                Pendaftaran Berobat Pasien
            </a>
            <small>Edit Data Pendaftaran Berobat Pasien</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Admin/Cpendaftaran'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Pendaftran Berobat Pasien</h3>
            </div>
            <div class="box-body">
                <?php foreach($pendaftaran as $pdf){ ?>
                <form method="post" action="<?php echo base_url().'Admin/Cpendaftaran/update'; ?>">

                    <div class="form-group">
                        <label class="font-weight-bold" for="pasien">Pasien</label>
                        <input type="hidden" value="<?php echo $pdf->id_daftar; ?>" name="id_daftar">
                        <select name="pasien" class="form-control" value="<?php echo $pdf->no_rm; ?>">
                            <option value="">- Pilih pasien</option>
                            <?php foreach($pasien as $ps){ ?>
                            <option value="<?php echo $ps->no_rm; ?>" <?=$ps->no_rm==$pdf->no_rm? "selected": null ?>>
                                <?php echo $ps->no_rm. ' | ' .$ps->nama_pasien; ?></option>

                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold" for="poliklinik">Poliklinik</label>
                        <select name="poliklinik" class="form-control" value="<?php echo $pdf->id_poli; ?>">
                            <option value="">- Pilih Poliklinik</option>
                            <?php foreach($poliklinik as $pl){ ?>
                            <option value="<?php echo $pl->id_poli; ?>"
                                <?=$pl->id_poli==$pdf->id_poli? "selected": null ?>>
                                <?php echo $pl->nama_poli; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="tgl_kunjungan">Tanggal Kunjungan</label>
                        <input type="date" class="form-control" name="tgl_kunjungan"
                            value="<?php echo $pdf->tgl_kunjungan; ?>" placeholder="Masukkan tgl kunjungan "
                            required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="keluhan">Keluhan</label>
                        <textarea class="form-control" name="keluhan" required="required"
                            placeholder="Masukkan keluhan"><?php echo $pdf->keluhan; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="pembayaran">pembayaran</label>
                        <textarea class="form-control" name="pembayaran" required="required"
                            placeholder="Masukkan pembayaran"><?php echo $pdf->pembayaran; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="petugas">petugas</label>

                        <select name="petugas" class="form-control" value="<?php echo $pdf->id; ?>">
                            <option value="">- Pilih petugas</option>
                            <?php foreach($petugas as $ptg){ ?>
                            <option value="<?php echo $ptg->id; ?>" <?=$ptg->id==$pdf->id_petugas? "selected": null ?>>
                                <?php echo $ptg->nama; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="pendaftaran_status">Status</label>
                        <select class="form-control" name="pendaftaran_status" required="required">
                            <option value="">- Pilih status</option>
                            <option <?php if($pdf->pendaftaran_status=="1"){echo "selected='selected'";} ?>value="1">
                                Sedang
                                proses</option>
                            <option <?php if($pdf->pendaftaran_status=="2"){echo "selected='selected'";} ?>value="2">
                                Selesai
                            </option>
                            <option <?php if($pdf->pendaftaran_status=="3"){echo "selected='selected'";} ?>value="3">
                                Rujuk
                            </option>
                        </select>

                    </div>
                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
                <?php } ?>
            </div>
        </div>
    </section>

</div>