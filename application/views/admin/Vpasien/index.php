<div class="content-wrapper">
    <section class="content-header">
        <h1><a href="<?php echo base_url().'Admin/CPasien/' ?>">
                Pasien
            </a>
            <small>/Data Pasien</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cpasien/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> Pasien Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Pasien</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>

                        <table class="table table-bordered table-hover table-datatable" id="dataTable" width="100%"
                            cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>No. Rm</th>
                                    <th>Nama</th>
                                    <th>TTL</th>
                                    <!-- <th>Jenis Kartu</th> -->
                                    <th>Alamat</th>
                                    <th>Rekam Medis</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $no = 1;
                                    foreach($pasien as $psn){
                                                ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $psn->no_rm?></td>
                                    <td><?php echo $psn->nama_pasien?></td>
                                    <td><?php echo $psn->tempat_lahir?><br><?php echo $psn->tgl_lahir?></td>
                                    <!-- <td><?php echo $psn->jenis_kartu?></td> -->
                                    <td><?php echo $psn->alamat?></td>
                                    <td>
                                        <a href="<?php echo base_url().'Admin/Cpasien/rekmed/'.$psn->no_rm; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-address-book"> riwayat</i>
                                        </a>
                                        <a target="_blank"
                                            href="<?php echo base_url().'Admin/Cpasien/kartuRm/'.$psn->no_rm; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-address-book"> Cetak
                                                riwayat</i>
                                        </a>
                                    </td>
                                    <td width="250">
                                        <a target="_blank"
                                            href="<?php echo base_url().'Admin/Cpasien/pasien_kartu/'.$psn->no_rm; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-address-card"></i>
                                        </a>
                                        <a href="<?php echo base_url().'Admin/Cpasien/edit/'.$psn->no_rm; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> </a>
                                        <a href="<?php echo base_url().'Admin/Cpasien/hapus/'.$psn->no_rm; ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm ('Yakin ingin menghapus?');"><i
                                                class="fa fa-trash"></i> </a>
                                        <a href="<?php echo base_url().'Admin/Cpasien/detail/'.$psn->no_rm; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-address-book"></i> </a>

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