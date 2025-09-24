<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cdokter/' ?>">
                Dokter
            </a>
            <small>/Data Dokter</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cdokter/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> dokter Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Dokter</h3>
                    </div>
                    <div class="box-body">
                    <?PHP Print $this->session->flashdata('ReturnCode');?>

                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nip</th>
                                    <th>Nama</th>
                                    <th>Spesialis</th>
                                    <th>Umur</th>
                                    <th>Jk</th>
                                    <th>Alamat</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($dokter as $dr){
                        ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $dr->nip?></td>
                                    <td><?php echo $dr->nama_dokter?></td>
                                    <td><?php echo $dr->spesialis?></td>
                                    <td><?php echo $dr->umur?></td>
                                    <td><?php echo $dr->jk?></td>
                                    <td><?php echo $dr->alamat?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Admin/Cdokter/edit/'.$dr->nip; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Admin/Cdokter/hapus/'.$dr->nip; ?>"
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