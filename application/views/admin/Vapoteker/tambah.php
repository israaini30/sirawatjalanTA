<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/CApoteker/' ?>">
                Apoteker
            </a>
            <small>/Tambah Data Apoteker</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Capoteker'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Apoteker</h3>
                    </div>
                    <div class="box-body">

                        <form action="<?php echo base_url(). 'Admin/Capoteker/tambah_aksi' ?>" method="post">


                            <div class="form-group">
                                <label class="font-weight-bold" for="nama">Nama*</label>
                                <input class="form-control" type="text" name="nama" placeholder="Nama apoteker"
                                    required="required" />
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="username">Username*</label>
                                <input class="form-control" type="text" name="username"
                                    placeholder="Masukkan username apoteker" required="required" />
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="password">Password</label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Masukkan password" required="required">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="no_hp">No Hp*</label>
                                <input class="form-control " type="text" name="no_hp" placeholder="No Hp"
                                    required="required" />
                            </div>


                            <input type="submit" class="btn btn-primary" value="Simpan">

                        </form>



                    </div>
                </div>

            </div>
        </div>

    </section>

</div>