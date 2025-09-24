<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Rekam Medis
            <small>CETAK KARTU REKAM MEDIS PASIEN</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">REKAM MEDIS PASIEN</h3>
                    </div>
                    <div class="box-body">
                        <div class="card">
                            <div class="card-header text-center">
                                <h6>Cari Pasien</h6>
                            </div>
                            <div class="card-body">
                                <form action="">
                                    <div class="form-group">
                                        <label class="font-weight-bold" for="no_rm">No RM</label>
                                        <select name="no_rm" class="form-control">
                                            <option value="">- Pilih Resep</option>
                                            <?php foreach($ambilresep as $rs){ ?>
                                            <option value="<?php echo $rs->id_resep; ?>">
                                                <?php echo  $rs->nama_pasien; ?> <?php echo  $rs->id_pendaftaran; ?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <input type="submit" class="btn btn-primary" value="Filter">
                                </form>
                            </div>
                        </div>

                        </br>
                        <?php
                            // membuat tombol cetak jika data sudah di filter
                            if(isset($_GET['resep'])){
                                $resep=$_GET['resep'];
                        ?>
                        <a class='btn btn-primary' target="_blank" href='<?php echo
                            base_url().'Apoteker/Ctrans_obat/resep_cetak/?resep='.$resep ?>'><i
                                class='fa fa-print'></i>
                            CETAK</a>
                        <?php
                        }
                        ?>
                        </br>
                        </br>
                        <div class="box-">

                            <table class="table table-bordered table-striped table-hover table-datatable"
                                id="dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Obat</th>
                                        <th>Resep</th>
                                        <th>Tanggal Transaksi</th>
                                        <th>Jumlah Obat</th>
                                        <th>Aturan Pakai</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                    $no = 1;
                    foreach($trans_resep as $to){
                        ?>
                                    <tr>
                                        <td><?= $no++?></td>
                                        <td><?= $to->id_obat?><br><?= $to->nama_obat?></n>
                                            <?= $to->satuan?></td>
                                        <td><?= $to->nama_pasien?></td>
                                        <td><?= $to->tgl_transaksi?></td>
                                        <td><?= $to->jumlah_obat?></td>
                                        <td><?= $to->aturan_pakai?></td>

                                    </tr>
                                    <?php 
                    }
                    ?>
                                </tbody>
                            </table>


                        </div>
                    </div>

                </div>
            </div>

    </section>

</div>