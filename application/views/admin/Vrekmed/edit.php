<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cpoliklinik/' ?>">
                Poliklinik
            </a>
            <small>Edit Data Poliklinik</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Admin/Cpoliklinik'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Poliklinik</h3>
            </div>
            <div class="box-body">
                <?php foreach($poliklinik as $pl){ ?>
                <form method="post" action="<?php echo base_url().'Admin/Cpoliklinik/update'; ?>">
                    <div class="form-group">
                        <label class="font-weight-bold" for="nama_poli">Nama Poliklinik</label>
                        <input type="hidden" value="<?php echo $pl->id_poli; ?>" name="id_poli">
                        <input type="text" class="form-control" name="nama_poli" value="<?php echo $pl->nama_poli; ?>"
                            placeholder="Masukkan Nama Poliklinik" required="required">
                    </div>

                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
                <?php } ?>
            </div>
        </div>
    </section>

</div>