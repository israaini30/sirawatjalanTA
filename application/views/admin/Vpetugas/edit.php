<div class="content-wrapper">
    <section class="content-header">
        <h1><a href="<?php echo base_url().'Admin/CPetugas/' ?>">
                Petugas
            </a>
            <small>/Edit Data petugas</small>

        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cpetugas'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Edit Data Petugas</h3>
                    </div>
                    <div class="box-body">
                        <?php foreach($petugas as $ptg){ ?>
                        <form method="post" action="<?php echo base_url().'Admin/Cpetugas/update'; ?>">
                            <div class="form-group">
                                <label class="font-weight-bold" for="nama">Nama Lengkap</label>
                                <input type="hidden" value="<?php echo $ptg->id; ?>" name="id">
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap"
                                    required="required" value="<?php echo $ptg->nama; ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="username">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Masukkan username"
                                    required="required" value="<?php echo $ptg->username; ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="password">Password</label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Masukkan password">
                                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah
                                    password.</small>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="nip">Nip</label>
                                <input type="text" class="form-control" name="nip" placeholder="Masukkan nip"
                                    required="required" value="<?php echo $ptg->nip; ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jabatan">jabatan</label>
                                <input type="text" class="form-control" name="jabatan" placeholder="Masukkan jabatan"
                                    required="required" value="<?php echo $ptg->jabatan; ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="no_hp">No Hp</label>
                                <input type="text" class="form-control" name="no_hp" placeholder="Masukkan no_hp"
                                    required="required" value="<?php echo $ptg->no_hp; ?>">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="jk">Jenis Kelamin</label>
                                <select class="form-control" id="jk" name="jk" required="required">

                                    <option value="">- Pilih Level -</option>

                                    <option <?php if($ptg->jk == "laki-laki"){echo"selected='selected'";}?>
                                        value="laki-laki">
                                        laki-laki</option>

                                    <option
                                        <?php if($ptg->jk=="perempuan"){echo"selected='selected'";}?>value="perempuan">
                                        perempuan</option>

                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="name">Alamat*</label>
                                <textarea class="form-control" name="alamat" required="required"
                                    placeholder="Alamat..."><?php echo $ptg->alamat ?></textarea>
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