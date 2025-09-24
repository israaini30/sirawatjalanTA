<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Pages
            <small>Laporan Transaksi Pengeluaran Obat</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Laporan Pengeluaran Obat</h3>
                    </div>
                    <div class="box-body">
                        <div class="card">
                            <div class="card-header text-center">
                                <h6>Filter berdasarkan tanggal</h6>
                            </div>
                            <div class="card-body">
                                <form action="">
                                    <div class="form-group">
                                        <label for="tgl_mulai" class="font-weight-bold">Tanggal mulai transaksi</label>
                                        <input type="date" class="form-control" name="tgl_mulai"
                                            placeholder="masukkan tanggal mulai daftar">
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_sampai" class="font-weight-bold">Tanggal sampai
                                            transaksi</label>
                                        <input type="date" class="form-control" name="tgl_sampai"
                                            placeholder="masukkan tanggal sampai daftar">
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold" for="obat">Nama Obat</label>
                                        <select name="obat" class="form-control">
                                            <option value="">- Pilih Obat</option>
                                            <?php foreach($obat as $obt){ ?>
                                            <option value="<?php echo $obt->id_obat; ?>"><?php echo  $obt->nama_obat; ?>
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
                            if(isset($_GET['tgl_mulai']) && isset($_GET['tgl_sampai']) && isset($_GET['obat'])){
                                $mulai = $_GET['tgl_mulai'];
                                $sampai = $_GET['tgl_sampai'];
                                $obat=$_GET['obat'];
                        ?>
                        <a class='btn btn-primary' target="_blank"
                            href='<?php echo
                            base_url().'Kepala/Claporan/transobat_cetak/?tgl_mulai='.$mulai.'&tgl_sampai='.$sampai.'&obat='.$obat ?>'><i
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