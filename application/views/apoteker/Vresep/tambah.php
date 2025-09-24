<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Apoteker/Cresep/' ?>">
                Resep
            </a>
            <small>Tambah Resep</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Apoteker/Cresep'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Resep</h3>
                    </div>
                    <div class="box-body">

                        <form method="post" action="<?php echo base_url().'Apoteker/Cresep/tambah_aksi'; ?>">

                            <div class="form-group">
                                <label class="font-weight-bold" for="pemeriksaan">Pemeriksaan</label>
                                <select name="pemeriksaan" class="form-control">
                                    <option value="">- Pilih pemeriksaan</option>
                                    <?php foreach($pemeriksaan as $pmr){ ?>
                                    <option value="<?php echo $pmr->id_periksa; ?>">
                                        <?php echo  $pmr->id_daftar.'  '.$pmr->no_rm.'  '.$pmr->nama_pasien; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="status_resep">Status</label>
                                <select class="form-control" name="status_resep" required="required">
                                    <option value="">- Pilih status</option>
                                    <option value="1">sedang proses</option>
                                    <option value="2">selesai</option>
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