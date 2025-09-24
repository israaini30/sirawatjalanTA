<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cdokter/' ?>">
                Dokter
            </a>
            <small>/Tambah Data Dokter</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Cdokter'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Dokter</h3>
                    </div>
                    <div class="box-body">

                        <form method="post" action="<?php echo base_url().'Admin/Cdokter/tambah_aksi'; ?>">

                            <div class="form-group">
                                <label class="font-weight-bold" for="nip">Nip</label>
                                <input type="text" class="form-control" name="nip" placeholder="Masukkan Nip Lengkap"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="nama_dokter">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_dokter"
                                    placeholder="Masukkan Nama Lengkap" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="spesialis">Spesialis</label>
                                <input type="text" class="form-control" name="spesialis"
                                    placeholder="Masukkan Spesialis" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="umur">Umur</label>
                                <input type="number" class="form-control" name="umur" placeholder="Masukkan umur lahir"
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jk">Jenis Kelamin</label>
                                <select class="form-control" id="jk" name="jk" required="required">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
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

