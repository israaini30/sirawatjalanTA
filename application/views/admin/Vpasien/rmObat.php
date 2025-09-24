<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Admin/CPasien/' ?>">
                Pasien
            </a>
            <small>Rekam Medis Pasien</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cpasien/rekmed'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h2 class="box-title"><b>Obat Pasien</b></h2>
                    </div>
                    <table class="table table-bordered table-hover table-datatable" id="dataTable" width="100%"
                        cellspacing="0">

                    </table>
                            <tr>
                                <td>No</td>
                                <td>No</td>
                                <td>No</td>

                            </tr>

                    <div class="box-header">

                        <table class="table table-bordered table-hover table-datatable" id="dataTable" width="100%"
                            cellspacing="0">


                            <tr>
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th>Satuan</th>
                            </tr>
                            <?php 
                                    $no = 1;
                                    foreach($obat as $psn){
                                                ?>
                            <tr>
                                <td><?php echo $no++?></td>
                                <td><?php echo $psn->nama_obat?></td>
                                <td><?php echo $psn->satuan?></td>
                            </tr>

                            <?php } ?>

                        </table>


                    </div>

                </div>

            </div>
        </div>

    </section>

</div>