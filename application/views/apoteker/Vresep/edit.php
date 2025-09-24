<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Apoteker/Cresep/' ?>">
                Resep
            </a>
            <small>/Edit Data Resep</small>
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
                        <h3 class="box-title">Edit Data Resep</h3>
                    </div>
                    <div class="box-body">

                        <?php foreach($resep as $rs){ ?>
                        <form method="post" action="<?php echo base_url().'Apoteker/Cresep/update'; ?>">

                            <div class="form-group">
                                <label class="font-weight-bold" for="pemeriksaan">periksa</label>
                                <input type="hidden" value="<?php echo $rs->id_resep; ?>" name="id_resep">
                                <select name="pemeriksaan" class="form-control" value="<?php echo $rs->id_reep; ?>">
                                    <option value="">- Pilih pemeriksaan</option>
                                    <?php foreach($pemeriksaan as $pmr){ ?>

                                    <option value="<?php echo $pmr->id_periksa; ?>"
                                        <?=$pmr->id_periksa==$rs->id_pemeriksaan? "selected": null ?>>

                                        <?php echo $pmr->id_pendaftaran. ' | ' .$pmr->id_periksa; ?></option>

                                    <?php } ?>
                                </select>
                            </div>


                            <div class="form-group">
                                <label class="font-weight-bold" for="status_resep">Status</label>
                                <select class="form-control" name="status_resep" required="required">
                                    <option value="">- Pilih Status Resep -</option>
                                    <option <?php if($rs->status_resep == "1"){ echo "selected='selected'";} ?>
                                        value="1">
                                        Sedang Proses
                                    </option>
                                    <option <?php if($rs->status_resep == "2"){ echo "selected='selected'";} ?>
                                        value="2">
                                        Selesai
                                    </option>

                                </select>
                            </div>

                            <input type="submit" class="btn btn-primary" value="Simpan">
                        </form>
                        <?php } ?>



                    </div>
                </div>

            </div>
        </div>

    </section>

</div>
<div class="container">
    <div class="card">
        <div class="card-header text-center">
            <h4>Tambah Apoteker Baru</h4>
        </div>
        <div class="card-body">
            <a href="<?php echo base_url().'admin/apoteker' ?>"
                class='btn btn-sm btnlight btn-outline-dark pull-right'><i class="fa fa-arrow-left"></i> Kembali</a>
            <br />
            <br />

        </div>
    </div>
</div>