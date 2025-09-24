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

                <a href="<?php echo base_url().'Admin/Cpasien'; ?>" class="btn btn-sm btn-primary">Kembali</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h2 class="box-title"><b>Rekam Medis Pasien</b></h2>
                        <br>
                    </div>
                    <!-- <div class="box-header">
                        <a target="_blank" href="<?php echo base_url().'Admin/Cpasien/kartuRm/'; ?>"
                            class="btn btn-sm btn-warning fa fa-print"> Cetak</a>
                        <a target="_blank" href="<?php echo base_url().'Admin/Cpasien/kartuRm/'; ?>"
                            class="btn btn-sm btn-primary"><i class="fa fa-address-card"></i>
                        </a>
                    </div> -->
                    <div class="box-header">
                        <?php foreach($pasien as $psn){ ?>

                        <table class="table table-bordered table-hover table-datatable" id="dataTable" width="100%"
                            cellspacing="0">

                            <tr>
                                <td width="12%"><b>No RM</b></td>
                                <td width="2%"> :</td>
                                <td><?php echo $psn->no_rm; ?></td>
                            </tr>
                            <tr>
                                <td><b>Nama Pasien</b></td>
                                <td>:</td>
                                <td><?php echo $psn->nama_pasien; ?></td>
                            </tr>
                            <tr>
                                <td><b>Golongan Darah</b></td>
                                <td>:</td>
                                <td><?php echo $psn->gol_darah; ?></td>
                            </tr>
                            <tr>
                                <td><b>Alamat</b></td>
                                <td>:</td>
                                <td><?php echo $psn->alamat; ?></td>
                            </tr>
                            <tr>
                                <td><b>Jenis Kartu</b></td>
                                <td>:</td>
                                <td><?php echo $psn->jenis_kartu; ?></td>
                            </tr>

                        </table>

                        <?php } ?>

                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-hover table-datatable" id="dataTable" width="100%"
                            cellspacing="0">
                            <tr>
                                <th>Tanggal Periksa</th>
                                <th>Anamnesa</th>
                                <th>Nama Diagnosa</th>
                                <th>Pengobatan</th>
                            </tr>

                            <?php 
                                    $no = 1;
                                    foreach($rekamedik as $rm){
                                                ?>
                            <tr>
                                <td><?php echo $rm->tgl_periksa?></td>
                                <td><?php echo $rm->anamnesa?></td>
                                <td><?php echo $rm->nama_diagnosa?></td>
                                <td>
                                    <?php echo $rm->nama_obat?>
                                </td>
                                <?php 
                                }
                                ?>
                            </tr>

                        </table>

                    </div>
                </div>



            </div>
        </div>

    </section>

</div>