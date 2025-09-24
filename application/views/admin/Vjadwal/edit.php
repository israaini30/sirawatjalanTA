<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cjadwal/' ?>">
                Jadwal
            </a>
            <small>/Edit Data Jadwal</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Admin/Cjadwal'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Jadwal</h3>
            </div>
            <div class="box-body">
                <?php foreach($jadwal as $jw){ ?>
                <form method="post" action="<?php echo base_url().'Admin/Cjadwal/update'; ?>">

                    <div class="form-group">
                        <label class="font-weight-bold" for="dokter">Dokter</label>
                        <input type="hidden" value="<?php echo $jw->id_jadwal; ?>" name="id_jadwal">
                        <select name="dokter" class="form-control" value="<?php echo $jw->id_dokter; ?>">
                            <option value="">- Pilih dokter</option>
                            <?php foreach($dokter as $dr){ ?>
                            <option value="<?php echo $dr->nip; ?>" <?=$dr->nip==$jw->id_dokter? "selected": null ?>>
                                <?php echo "Nama : ". $dr->nama_dokter. ' | Spesialis : ' .$dr->spesialis; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold" for="hari">Hari</label>
                        <input type="text" class="form-control" name="hari" value="<?php echo $jw->hari; ?>"
                            placeholder="Masukkan hari " required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="jam_awal">Jam awal</label>
                        <input type="time" class="form-control" name="jam_awal" value="<?php echo $jw->jam_awal; ?>"
                            placeholder="Masukkan Jam awal " required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="jam_akhir">Jam Akhir</label>
                        <input type="time" class="form-control" name="jam_akhir" value="<?php echo $jw->jam_akhir; ?>"
                            placeholder="Masukkan jam akhir Lengkap" required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="ket">Keterangan</label>
                        <textarea class="form-control" name="ket" required="required"
                            placeholder="Masukkan keterangan"><?php echo $jw->ket; ?></textarea>
                    </div>

                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
                <?php } ?>
            </div>
        </div>
    </section>

</div>