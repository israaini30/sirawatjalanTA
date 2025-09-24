<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/Ckk/' ?>">
                Kartu Keluarga
            </a>
            <small>Edit Data Kartu Keluarga</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Admin/Ckk'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Kartu Keluarga</h3>
            </div>
            <div class="box-body">
                <?php foreach($kartu_keluarga as $kk){ ?>
                <form method="post" action="<?php echo base_url().'Admin/Ckk/update'; ?>">
                <div class="form-group">
                        <label class="font-weight-bold" for="no_kk">No KK</label>
                        <input type="text" class="form-control" name="no_kk" value="<?php echo $kk->no_kk; ?>"
                            placeholder="Masukkan No KK" required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="nama_kk">Nama Kepala Keluarga</label>
                        <!-- <input type="hidden" value="<?php echo $kk->no_kk; ?>" name="no_kk"> -->
                        <input type="text" class="form-control" name="nama_kk" value="<?php echo $kk->nama_kk; ?>"
                            placeholder="Masukkan Nama KK" required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="alamat">Alamat</label>
                        <input type="text" class="form-control" name="alamat" value="<?php echo $kk->alamat; ?>"
                            placeholder="Masukkan Alamat KK" required="required">
                    </div>

                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
                <?php } ?>
            </div>
        </div>
    </section>

</div>