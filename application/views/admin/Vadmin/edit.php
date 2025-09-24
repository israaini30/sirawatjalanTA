<div class="content-wrapper">
    <section class="content-header">
        <h1><a href="<?php echo base_url().'Admin/Cadmin/' ?>">
                Admin
            </a>
            <small>/Edit Data petugas</small>

        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cadmin'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Edit Data Admin</h3>
                    </div>
                    <div class="box-body">
                        <?php foreach($admin as $adm){ ?>
                        <form method="post" action="<?php echo base_url().'Admin/Cadmin/update'; ?>">
                            <div class="form-group">
                                <label class="font-weight-bold" for="username">Username</label>
                                <input type="hidden" value="<?php echo $adm->id; ?>" name="id">
                                <input type="text" class="form-control" name="username" placeholder="Masukkan username"
                                    required="required" value="<?php echo $adm->username; ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="password">Password</label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Masukkan password">
                                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah
                                    password.</small>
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