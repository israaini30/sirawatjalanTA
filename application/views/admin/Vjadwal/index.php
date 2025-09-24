<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cjadwal/' ?>">
                Jadwal
            </a>
            <small>/Data jadwal</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cjadwal/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> Jadwal Baru</a>

                <br />
                <br />
                

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Jadwal</h3>
                    </div>
                    <div class="box-body">
                    <?PHP Print $this->session->flashdata('ReturnCode');?>
                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>jadwal</th>
                                    <th>Hari</th>
                                    <th>Jam Awal</th>
                                    <th>Jam Akhir</th>
                                    <th>Ket</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($jadwal as $jw){
                        ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $jw->nama_dokter?><br><?php echo $jw->nip?></td>
                                    <td><?php echo $jw->hari?></td>
                                    <td><?php echo $jw->jam_awal?></td>
                                    <td><?php echo $jw->jam_akhir?></td>
                                    <td><?php echo $jw->ket?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Admin/Cjadwal/edit/'.$jw->id_jadwal; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Admin/Cjadwal/hapus/'.$jw->id_jadwal; ?>"
                                            class="btn btn-sm btn-danger"><i class="fa fa-trash" onclick="return confirm ('Yakin ingin menghapus?');"></i> Hapus</a>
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