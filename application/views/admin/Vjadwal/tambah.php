<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cjadwal/' ?>">
                Jadwal
            </a>
            <small>/Tambah Data Jadwal</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Admin/Cjadwal'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Data Jadwal</h3>
                    </div>
                    <div class="box-body">

                        <form method="post" action="<?php echo base_url().'Admin/Cjadwal/tambah_aksi'; ?>">

                            <div class="form-group">
                                <label class="font-weight-bold" for="dokter">Dokter</label>
                                <select name="dokter" class="form-control">
                                    <option value="">- Pilih dokter</option>
                                    <?php foreach($dokter as $dr){ ?>
                                    <option value="<?php echo $dr->nip; ?>">
                                        <?php echo "Nama : ". $dr->nama_dokter. ' | Spesialis : ' .$dr->spesialis; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold" for="hari">Hari</label>
                                <input type="text" class="form-control" name="hari" placeholder="Masukkan hari "
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jam_awal">Jam awal</label>
                                <input type="time" class="form-control" name="jam_awal" placeholder="Masukkan Jam awal "
                                    required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jam_akhir">Jam Akhir</label>
                                <input type="time" class="form-control" name="jam_akhir"
                                    placeholder="Masukkan jam akhir Lengkap" required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="ket">Keterangan</label>
                                <textarea class="form-control" name="ket" required="required"
                                    placeholder="Masukkan keterangan"></textarea>
                            </div>


                            <input type="submit" class="btn btn-primary" value="Simpan">
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </section>

</div>