<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Apoteker/Cobat/' ?>">
                Obat
            </a>
            <small>/Tambah  Data Obat</small>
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
                        <h3 class="box-title">Tambah Data Obat</h3>
                    </div>
                    <div class="box-body">

                        <form method="post" action="<?php echo base_url().'Apoteker/Cobat/tambah_aksi'; ?>">
                            <div class="form-group">
                                <label class="font-weight-bold" for="nama_obat">Nama Obat</label>
                                <input type="text" class="form-control" name="nama_obat"
                                    placeholder="Masukkan Nama Obat" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="satuan">Satuan</label>
                                <input type="text" class="form-control" name="satuan" placeholder="Masukkan satuan"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="stok">Stok</label>
                                <input type="number" class="form-control" name="stok" placeholder="Masukkan stok"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="kadarluarsa">Tanggal kadarluarsa</label>
                                <input type="date" class="form-control" name="kadarluarsa"
                                    placeholder="Masukkan kadarluarsa" required="required">
                            </div>

                            <input type="submit" class="btn btn-primary" value="Simpan">
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </section>

</div>