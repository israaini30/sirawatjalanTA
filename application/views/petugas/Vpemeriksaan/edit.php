<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Petugas/Cpemeriksaan/' ?>">
                Pemeriksaan
            </a>
            <small>Edit Halaman</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Petugas/Cpemeriksaan'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Pemeriksaan</h3>
            </div>
            <div class="box-body">

                <?php foreach($pemeriksaan as $pmr){ ?>
                <form method="post" action="<?php echo base_url().'Petugas/Cpemeriksaan/update'; ?>">

                    <div class="form-group">
                        <label class="font-weight-bold" for="daftar">pendaftar</label>
                        <input type="hidden" value="<?php echo $pmr->id_periksa; ?>" name="id_periksa">
                        <select name="daftar" class="form-control">
                            <option value="">- Pilih pasien</option>
                            <?php foreach($pendaftaran as $pdf){ ?>
                            <option value="<?php echo $pdf->id_daftar; ?>"
                                <?=$pdf->id_daftar==$pmr->id_pendaftaran? "selected": null ?>>
                                <?php echo  $pdf->no_rm. ' | Keluhan : ' .$pdf->keluhan; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold" for="tgl_periksa">Tanggal periksa</label>
                        <input type="date" class="form-control" name="tgl_periksa"
                            value="<?php echo $pmr->tgl_periksa; ?>" placeholder="Masukkan tanggal periksa "
                            required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="jamtensi_awal">Tensi</label>
                        <input type="number" class="form-control" name="tensi" value="<?php echo $pmr->tensi; ?>"
                            placeholder="Masukkan Tensi " required="required">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="anamnesa">anamnesa</label>
                        <textarea class="form-control" name="anamnesa" required="required"
                            placeholder="Masukkan Anamnesa"><?php echo $pmr->anamnesa; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold" for="daftar">Dokter</label>
                        <select name="dokter" class="form-control">
                            <option value="">- Pilih dokter</option>
                            <?php foreach($dokter as $dr){ ?>
                            <option value="<?php echo $dr->nip; ?>" <?=$dr->nip==$pmr->id_dokter? "selected": null ?>>
                                <?php echo "Nama : ". $dr->nip. ' | Spesialis : ' .$dr->nama_dokter; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>

                <?php } ?>
            </div>
        </div>

    </section>

</div>