<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cpoliklinik/' ?>">
                Poliklinik
            </a>
            <small>/Data poliklinik</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

              <a href="<?php echo base_url().'Admin/Cpoliklinik/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> poliklinik Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Poliklinik</h3>
                    </div>
                    <div class="box-body">
                    <?PHP Print $this->session->flashdata('ReturnCode');?>
                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable"> 
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Poli</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($poliklinik as $pl){
                        ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $pl->nama_poli?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Admin/Cpoliklinik/edit/'.$pl->id_poli; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Admin/Cpoliklinik/hapus/'.$pl->id_poli; ?>"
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