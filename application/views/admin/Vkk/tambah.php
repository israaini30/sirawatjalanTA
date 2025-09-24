<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/Ckk/' ?>">
                Kartu Keluarga
            </a>
            <small>/Tambah Data Kartu Keluarga</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Ckk'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Kartu Keluarga</h3>
                    </div>
                    <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCodee');?>

                        <form method="post" action="<?php echo base_url().'Admin/Ckk/tambah_aksi'; ?>">

                            <div class="form-group">
                                <label class="font-weight-bold" for="no_kk">Nomor Kartu Keluarga</label>
                                <input type="text" class="form-control" name="no_kk"
                                    placeholder="Masukkan Nomor Kartu Keluarga " required="required">
                                <small class="form-text text-danger"><?php echo form_error('no_kk');?></small>

                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="nama_kk">Nama Kepala Keluarga</label>
                                <input type="text" class="form-control" name="nama_kk"
                                    placeholder="Masukkan Nama Kepala Keluarga " required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="alamat">Alamat</label>
                                <textarea class="form-control" name="alamat" required="required"
                                    placeholder="Masukkan alamat"></textarea>
                            </div>

                            <input type="submit" class="btn btn-primary" value="Simpan">
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </section>

</div>