<div class="content-wrapper">
    <section class="content-header">
        <h1><a href="<?php echo base_url().'Admin/Cadmin' ?>">
                Admin
                <small>/Data admin</small>
            </a>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cadmin/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> Admin Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Admin</h3>
                    </div>
                    <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>

                        <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%"
                            cellspacing="0">
                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no=1;
                                foreach ($admin as $adm): ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $adm->username?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Admin/Cadmin/edit/'.$adm->id; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Admin/Cadmin/admin_hapus/'.$adm->id; ?>"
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