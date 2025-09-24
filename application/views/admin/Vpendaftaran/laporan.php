<div class="content-wrapper">
    <section class="content-header">
        <h1>
         Pendaftaran Berobat Pasien
            <small>/Laporan Pendaftaran Berobat Pasien</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Laporan Pendaftaran Berobat Pasien</h3>
                    </div>
                    <div class="box-body">
                        <div class="card">
                            <div class="card-header text-center">
                                <h6>Filter berdasarkan tanggal</h6>
                            </div>
                            <div class="card-body">
                                <form action="">
                                    <div class="form-group">
                                        <label for="tgl_mulai" class="font-weight-bold">Tanggal mulai daftar</label>
                                        <input type="date" class="form-control" name="tgl_mulai"
                                            placeholder="masukkan tanggal mulai daftar">
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_sampai" class="font-weight-bold">Tanggal sampai daftar</label>
                                        <input type="date" class="form-control" name="tgl_sampai"
                                            placeholder="masukkan tanggal sampai daftar">
                                    </div>
                                    <input type="submit" class="btn btn-primary" value="Filter">
                                </form>
                            </div>
                        </div>

                        </br>
                        <?php
                            // membuat tombol cetak jika data sudah di filter
                            if(isset($_GET['tgl_mulai']) && isset($_GET['tgl_sampai'])){
                                $mulai = $_GET['tgl_mulai'];
                                $sampai = $_GET['tgl_sampai'];
                        ?>
                        <a class='btn btn-primary' target="_blank" href='<?php echo
                            base_url().'Admin/Cpendaftaran/cetak/?tgl_mulai='.$mulai.'&tgl_sampai='.$sampai ?>'><i
                                class='fa fa-print'></i>
                            CETAK</a>
                        <?php
                        }
                        ?>
                        </br>
                        </br>
                        <div class="box-">

                            <table class="table table-bordered table-striped table-hover tabledatatable" id="dataTable">
                                <thead>
                                    <tr>
                                        <th width="1%">No</th>
                                        <th>Id Pendaftaran</th>
                                        <th>Tgl kunjungan</th>
                                        <th>Nama/No.RM</th>
                                        <th> Umur</th>
                                        <th>Jenis kartu</th>
                                        <th> Poli Tujuan</th>
                                        <th>Petugas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    foreach($pendaftaran as $pdf){
                                        ?>
                                    <tr>
                                        <td><?php echo $no++?></td>
                                        <td><?php echo $pdf->id_daftar?></td>
                                        <td><?php echo date('d-m-Y',strtotime($pdf->tgl_kunjungan)); ?></td>
                                        <td><?php echo $pdf->nama_pasien?>/ <br> <?php echo $pdf->no_rm?></td>
                                        <td><?php echo $pdf->umur?></td>
                                        <td><?php echo $pdf->jenis_kartu?></td>
                                        <td><?php echo $pdf->nama_poli?></td>
                                        <td><?php echo $pdf->nama?></td>
                                        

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