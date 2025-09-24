<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Petugas/Cpemeriksaan/' ?>">
                Pemeriksaan
            </a>
            <small>Tambah Pemeriksaan</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">
                <a href="<?php echo base_url().'Petugas/Cpemeriksaan'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />
                <table width="100%" padding: 8px border="1px" align="center">
                    <tr>
                        <td width="50%">

                            <div class="box box-primary">
                                <div class="box-header">
                                    <h3 class="box-title">Tambah Pemeriksaan</h3>
                                </div>
                                <div class="box-body">
                                    <h3>Pemeriksaan</h3>
                                    <form method="post"
                                        action="<?php echo base_url().'Petugas/Cpemeriksaan/tambah_aksi'; ?>">

                                        <div class="form-group">
                                            <label class="font-weight-bold" for="daftar">pendaftar</label>
                                            <select name="daftar" class="form-control">
                                                <option value="">- Pilih pasien</option>
                                                <?php foreach($pendaftaran as $pdf){ ?>
                                                <option value="<?php echo $pdf->id_daftar; ?>">
                                                    <?php echo  $pdf->no_rm.'/'.$pdf->nama_pasien. ' | Poli Tujuan: ' .$pdf->nama_poli. ' | Keluhan : ' .$pdf->keluhan; ?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="font-weight-bold" for="tgl_periksa">Tanggal periksa</label>
                                            <input type="text" class="form-control" name="tgl_periksa"
                                                placeholder="Masukkan tanggal periksa " required="required"
                                                value="<?php echo date("d-m-Y"); ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="jamtensi_awal">Tensi</label>
                                            <input type="number" class="form-control" name="tensi"
                                                placeholder="Masukkan Tensi " required="required">
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="anamnesa">anamnesa</label>
                                            <textarea class="form-control" name="anamnesa" required="required"
                                                placeholder="Masukkan Anamnesa"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="diagnosa">diagnosa</label>
                                            <select name="diagnosa" class="form-control">
                                                <option value="">- Pilih diagnosa</option>
                                                <?php foreach($diagnosa as $dg){ ?>
                                                <option value="<?php echo $dg->id_diagnosa; ?>">
                                                    <?php echo  $dg->nama_diagnosa; ?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="font-weight-bold" for="terapi">Terapi</label>
                                            <input type="text" class="form-control" name="terapi"
                                                placeholder="Masukkan terapi " required="required">
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="tindakan">Tindakan</label>
                                            <input type="text" class="form-control" name="tindakan"
                                                placeholder="Masukkan tindakan " required="required">
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="ket">ket</label>
                                            <textarea class="form-control" name="ket" required="required"
                                                placeholder="Masukkan ketetangan"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="status">Status</label>
                                            <select class="form-control" name="status" required="required">
                                                <option value="">- Pilih status</option>
                                                <option value="1">Selesai</option>
                                                <option value="2">rujuk</option>
                                            </select>

                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="daftar">Dokter</label>
                                            <select name="dokter" class="form-control">
                                                <option value="">- Pilih dokter</option>
                                                <?php foreach($dokter as $dr){ ?>
                                                <option value="<?php echo $dr->nip; ?>">
                                                    <?php echo "Nama : ". $dr->nip. ' | Spesialis : ' .$dr->nama_dokter; ?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <hr>
                                        <h3 class="box-title">Tambah Resep</h3>


                                        <input type="submit" class="btn btn-primary" value="Simpan">
                                    </form>

                                </div>

                            </div>

                        </td>
                        <td width="2%"></td>
                        <td width="50%">
                            <div class="box box-primary">
                                <div class="box-header">
                                    <h3 class="box-title">Tambah Resep Obat</h3>
                                </div>
                                <div class="box-body">

                                    <form method="post"
                                    
                                        action="<?php echo base_url().'Petugas/Ctrans_obat/tambah_aksi'; ?>">
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="id_periksa">ID periksa</label>
                                            <input type="text" class="form-control" name="id_periksa"
                                                placeholder="Masukkan Id Periksa " required="required" value="<?php echo $periksa_id->id_periksa; ?>"readonly>
                                        </div>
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
                                            <label class="font-weight-bold" for="tgl_transaksi">Tanggal
                                                Transaksi</label>
                                            <input type="text" class="form-control" name="tgl_transaksi"
                                                value="<?php echo date("d-m-Y"); ?>" readonly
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
                            <div class="box box-primary">
                                <div class="box-header">
                                    <h3 class="box-title">List Transaksi Obat</h3>
                                </div>
                                <!-- <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>

                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Obat</th>
                                    <th>Resep</th>
                                    <th>Tanggal Transaksi</th>
                                    <th>Jumlah Obat</th>
                                    <th>Aturan Pakai</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach($trans_obat as $to){
                                    ?>
                                <tr>
                                    <td><?= $no++?></td>
                                    <td><?= $to->id_obat?><br><?= $to->nama_obat?></n>
                                        <?= $to->satuan?></td>
                                    <td><?= $to->nama_pasien?></td>
                                    <td><?= $to->tgl_transaksi?></td>
                                    <td><?= $to->jumlah_obat?></td>
                                    <td><?= $to->aturan_pakai?></td>
                                    <td>
                                        <a href="<?= base_url().'Petugas/Ctrans_obat/hapus/'.$to->id_trans; ?>"
                                            class="btn btn-sm btn-warning" onclick="return confirm ('Yakin ingin membatalkan?');"><i class="glyphicon glyphicon-remove"></i>
                                            Batalkan</a>
                                    </td>
                                </tr>
                                <?php 
                    }
                    ?>
                            </tbody>
                        </table>
                    </div>
                </div> -->


                        </td>
                    </tr>


                </table>




            </div>
        </div>

    </section>

</div>