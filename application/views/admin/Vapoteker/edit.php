<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/CApoteker/' ?>">
                Apoteker
            </a>
            <small>/Edit Data Apoteker</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Admin/Capoteker'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Apoteker</h3>
            </div>
            <div class="box-body">
                <?php foreach($apoteker as $apt){ ?>
                <form method="post" action="<?php echo base_url().'Admin/Capoteker/update'; ?>">
                    <div class="form-group">
                        <label class="font-weight-bold" for="nama">Nama Lengkap</label>
                        <input type="hidden" value="<?php echo $apt->id; ?>" name="id">
                        <input type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap"
                            required="required" value="<?php echo $apt->nama; ?>">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="username">Username</label>
                        <input type="text" class="form-control" name="username" placeholder="Masukkan username"
                            required="required" value="<?php echo $apt->username; ?>">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="password">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Masukkan password">
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold" for="no_hp">No Hp</label>
                        <input type="text" class="form-control" name="no_hp" placeholder="Masukkan no_hp"
                            required="required" value="<?php echo $apt->no_hp; ?>">
                    </div>

                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
                <?php } ?>
            </div>
        </div>


    </section>

</div>