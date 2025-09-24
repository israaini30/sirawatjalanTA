<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Apoteker/Ctrans_obat/' ?>">
                Transaksi Obat
            </a>
            <small>Tambah Transaksi Obat</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">
                <a href="<?php echo base_url().'Apoteker/Ctrans_obat'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Tambah Transaksi Obat</h3>
                    </div>
                    <div class="box-body">

                        <form method="post" action="<?php echo base_url().'Apoteker/Ctrans_obat/tambah_aksi'; ?>">
                            <div class="form-group">
                                <label class="font-weight-bold" for="obat">Obat</label>
                                <select name="obat" class="form-control">
                                    <option value="">- Pilih obat</option>
                                    <?php foreach($obat as $obt){ ?>
                                    <option value="<?php echo $obt->id_obat; ?>">
                                        <?php echo $obt->nama_obat. ' | ' .$obt->id_obat; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="resep">Resep</label>
                                <select name="resep" class="form-control">
                                    <option value="">- Pilih resep</option>
                                    <?php foreach($resep as $rs){ ?>
                                    <option value="<?php echo $rs->id_resep; ?>">
                                        <?php echo  $rs->nama_pasien. ' | ' .$rs->id_pendaftaran; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="tgl_transaksi">Tanggal Transaksi</label>
                                <input type="date" class="form-control" name="tgl_transaksi"
                                    placeholder="Masukkan Tanggal transaksi " required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="jumlah_obat">Jumlah Obat</label>
                                <input type="number" class="form-control" name="jumlah_obat"
                                    placeholder="Masukkan Jumlah Obat " required="required">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="aturan_pakai">Aturan Pakai</label>
                                <input type="text" class="form-control" name="aturan_pakai"
                                    placeholder="Masukkan Aturan Pakai " required="required">
                            </div>


                            <input type="submit" class="btn btn-primary" value="Simpan">
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </section>

</div>