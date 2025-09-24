<div class="content-wrapper">
    <section class="content-header">
        <h1><a href="<?php echo base_url().'Admin/CPetugas' ?>">
                Petugas
                <small>/Data petugas</small>
            </a>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cpetugas/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> Petugas Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Petugas</h3>
                    </div>
                    <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>

                        <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%"
                            cellspacing="0">
                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Nip</th>
                                    <th>Jabatan</th>
                                    <th>HP</th>
                                    <th>Jenis Kelamin</th>
                                    <th>alamat</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no=1;
                                foreach ($petugas as $ptg): ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $ptg->nama?></td>
                                    <td><?php echo $ptg->username?></td>
                                    <td><?php echo $ptg->nip?></td>
                                    <td><?php echo $ptg->jabatan?></td>
                                    <td><?php echo $ptg->no_hp?></td>
                                    <td><?php echo $ptg->jk?></td>
                                    <td><?php echo $ptg->alamat?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Admin/Cpetugas/edit/'.$ptg->id; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Admin/Cpetugas/petugas_hapus/'.$ptg->id; ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm ('Yakin ingin menghapus?');"><i
                                                class="fa fa-trash"></i> Hapus</a>
                                    </td>
                                </tr>

                                <?php endforeach; ?>
                            </tbody>

                        </table>



                    </div>
                </div>

            </div>
        </div>

    </section>

</div>