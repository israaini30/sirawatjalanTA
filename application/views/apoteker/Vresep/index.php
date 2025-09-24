<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Apoteker/Cresep/' ?>">
                Resep
            </a>
            <small>/Data Resep</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?= base_url().'Apoteker/Cresep/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> Resep Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Resep</h3>
                    </div>
                    <div class="box-body">
                        <!-- <?PHP Print $this->session->flashdata('ReturnCode');?> -->

                        <!-- <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash');?>"></div> -->

                        <?PHP Print $this->session->flashdata('ReturnCode');?>



                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pemeriksaan</th>
                                    <th>Umur</th>
                                    <!-- <th>Status</th> -->
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($resep as $rs){
                        ?>
                                <tr>
                                    <td><?= $no++?></td>
                                    <td><?= $rs->no_rm?><br><?= $rs->nama_pasien?></td>
                                    <td><?= $rs->umur?></td>

                                    <!-- <td>
                                        <?php
                                if($rs->status_resep=='1'){
                                    echo"<span class='label label-warning' style='font-weight: 700;'><b> SEDANG PROSES </b></span>";

                                }else if($rs->status_resep=='2'){
                                    echo"<span class='label label-success' style='font-weight: 700;'><b> SELESAI </b></span>";
                                }
                                 ?>
                                    </td> -->

                                    <td width="250">
                                        <!-- <a target="_blank"
                                            href="<?php echo base_url().'Apoteker/Cresep/cetak_resep/'.$rs->id_resep; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-address-card"></i> Cetak Resep
                                            </a> -->
                                        <a href="<?= base_url().'Apoteker/Cresep/edit/'.$rs->id_resep; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?= base_url().'Apoteker/Cresep/hapus/'.$rs->id_resep; ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm ('Yakin ingin menghapus?');"><i class="fa fa-trash"></i>
                                            Hapus</a>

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