<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cpoliklinik/' ?>">
                Poliklinik
            </a>
            <small>/Tambah Data Poliklinik</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Cpoliklinik'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Poliklinik</h3>
                    </div>
                    <div class="box-body">
                        <form method="post" action="<?php echo base_url().'Admin/Cpoliklinik/tambah_aksi'; ?>">

                            <div class="form-group">
                                <label class="font-weight-bold" for="nama_poli">Nama Poli</label>
                                <input type="text" class="form-control" name="nama_poli"
                                    placeholder="Masukkan Nama Poli " required="required">
                            </div>

                            <input type="submit" class="btn btn-primary" value="Simpan">
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </section>

</div>