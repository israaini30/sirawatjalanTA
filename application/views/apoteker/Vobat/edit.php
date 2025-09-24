<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Apoteker/Cobat/' ?>">
                Obat
            </a>
            <small>/Edit Data Obat</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Apoteker/Cobat'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Edit Data Obat</h3>
                    </div>
                    <div class="box-body">

                        <?php foreach($obat as $obt){ ?>
                        <form method="post" action="<?php echo base_url().'Apoteker/Cobat/update'; ?>">

                            <div class="form-group">
                                <label class="font-weight-bold" for="nama_obat">Nama Lengkap</label>
                                <input type="hidden" value="<?php echo $obt->id_obat; ?>" name="id_obat">
                                <input type="text" class="form-control" name="nama_obat"
                                    value="<?php echo $obt->nama_obat; ?>" placeholder="Masukkan Nama Obat"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="satuan">Satuan</label>
                                <input type="text" class="form-control" name="satuan"
                                    value="<?php echo $obt->satuan; ?>" placeholder="Masukkan Satuan"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="stok">Stok</label>
                                <input type="number" class="form-control" name="stok" value="<?php echo $obt->stok; ?>"
                                    placeholder="Masukkan tempat lahir" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="kadarluarsa">Kadarluarsa</label>
                                <input type="date" class="form-control" name="kadarluarsa"
                                    value="<?php echo $obt->kadarluarsa; ?>" placeholder="Masukkan tanggal kadarluarsa"
                                    required="required">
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