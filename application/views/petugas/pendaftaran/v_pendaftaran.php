<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Pendaftaran
            <small>Data Pendaftaran</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Pendaftaran</h3>
                    </div>
                    <div class="box-body">

                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Id Daftar</th>
                                    <th> Pasien</th>
                                    <th> Poli</th>
                                    <th>Tgl kunjungan</th>
                                    <th>Keluhan</th>
                                    <th>Pembayaran</th>
                                    <th>Jenis kartu</th>
                                    <th>Petugas</th>
                                    <th>Status</th>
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
                                    <td><?php echo $pdf->no_rm?> <br> <?php echo $pdf->nama_pasien?></td>
                                    <td><?php echo $pdf->nama_poli?></td>
                                    <td><?php echo date('d-m-Y',strtotime($pdf->tgl_kunjungan)); ?></td>
                                    <td><?php echo $pdf->keluhan?></td>
                                    <td><?php echo $pdf->pembayaran?></td>
                                    <td><?php echo $pdf->jenis_kartu?></td>
                                    <td><?php echo $pdf->nama?></td>
                                    <td>

                                        <?php 
                                            if($pdf->pendaftaran_status == "1"){
                                            
                                                echo"<span class='label label-danger' style='font-weight: 700;'><b> BELUM DI-PERIKSA </b></span>";
                                            }else if($pdf->pendaftaran_status=="2"){
                                                echo"<span class='label label-success' style='font-weight: 700;'><b> TELAH DI-DIPERIKSA </b></span>";

                                            }else if($pdf->pendaftaran_status=="3"){
                                                echo"<span class='label label-primary' style='font-weight: 700;'><b> RUJUK </b></span>";
                                            }
                                        ?>
                                    </td>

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