<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Apoteker/Cobat/' ?>">
                Obat
            </a>
            <small>Data Obat</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Apoteker/Cobat/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> Obat Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Obat</h3>
                    </div>
                    <div class="box-body">

                        <?PHP Print $this->session->flashdata('ReturnCode');?>

                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Obat</th>
                                    <th>Nama Obat</th>
                                    <th>Satuan</th>
                                    <th>Stok</th>
                                    <th>Kadarluarsa</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($obat as $obt){
                        ?>
                                <tr>
                                    <td><?php echo $no++?></td>

                                    <td><?php echo $obt->id_obat?></td>
                                    <td><?php echo $obt->nama_obat?></td>
                                    <td><?php echo $obt->satuan?></td>
                                    <td><?php echo $obt->stok?></td>
                                    <td><?php echo $obt->kadarluarsa?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Apoteker/Cobat/edit/'.$obt->id_obat; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Apoteker/Cobat/hapus/'.$obt->id_obat; ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm ('Yakin ingin menghapus?');"><i
                                                class="fa fa-trash"></i> Hapus</a>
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