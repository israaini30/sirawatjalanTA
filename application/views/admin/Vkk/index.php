<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Ckk/' ?>">
                Kartu keluarga
            </a>
            <small>/Data Kartu keluarga</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

              <a href="<?php echo base_url().'Admin/Ckk/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> Kartu Keluarga Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Katu keluarga</h3>
                    </div>
                    <div class="box-body">
                    <?PHP Print $this->session->flashdata('ReturnCode');?>
                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable"> 
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No KK</th>
                                    <th>Nama KK</th>
                                    <th>Alamat</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($kartu_keluarga as $kk){
                        ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $kk->no_kk?></td>
                                    <td><?php echo $kk->nama_kk?></td>
                                    <td><?php echo $kk->alamat?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Admin/Ckk/edit/'.$kk->no_kk; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Admin/Ckk/hapus/'.$kk->no_kk; ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm ('Yakin ingin menghapus?');"><i class="fa fa-trash"></i> Hapus</a>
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