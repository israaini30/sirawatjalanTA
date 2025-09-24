<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <h1><a href="<?php echo base_url().'Admin/CPetugas/' ?>">
            Petugas
            </a>
            <a href="<?php echo base_url().'Admin/CPetugas/tambah' ?>">
            <small>/Tambah Data petugas</small>
            </a>
        </h1>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Cpetugas'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Petugas</h3>
                    </div>
                    <div class="box-body">
                        <form action="<?php echo base_url(). 'Admin/Cpetugas/tambah_aksi' ?>" method="post">


                            <div class="form-group">
                                <label class="font-weight-bold" for="nama">Nama*</label>
                                <input class="form-control" type="text" name="nama" placeholder="Nama petugas"
                                    required="required" />
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="username">Username*</label>
                                <input class="form-control" type="text" name="username"
                                    placeholder="Masukkan username petugas" required="required" />
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="password">Password</label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Masukkan password" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="nip">Nip*</label>
                                <input class="form-control" type="text" name="nip" placeholder="Masukkan nip petugas"
                                    required="required" />
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jabatan">jabatan*</label>
                                <input class="form-control" type="text" name="jabatan"
                                    placeholder="Masukkan nip petugas" required="required" />
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="no_hp">No Hp*</label>
                                <input class="form-control " type="text" name="no_hp" placeholder="No Hp"
                                    required="required" />
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jk">Jenis Kelamin*</label>
                                <select class="form-control" id="jk" name="jk" required="required">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="name">Alamat*</label>
                                <textarea class="form-control" name="alamat" required="required"
                                    placeholder="Alamat..."></textarea>
                            </div>

                            <input type="submit" class="btn btn-primary" value="Simpan">

                        </form>



                    </div>
                </div>

            </div>
        </div>

    </section>

</div>