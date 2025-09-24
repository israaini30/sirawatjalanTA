<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/CApoteker/' ?>">
                Apoteker
            </a>
            <small>/Data Apoteker</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Capoteker/tambah' ?>" class='btn btn-sm btn-primary pull-left'><i
                        class="fa fa-plus"></i> apoteker Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Apoteker</h3>
                    </div>
                    <div class="box-body table-responsive">
                    <?PHP Print $this->session->flashdata('ReturnCode');?>
                        <table class="table table-bordered table-hover table-datatable" id="dataTable" width="100%"
                            cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>HP</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no=1;
                                foreach ($apoteker as $apt): ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $apt->nama?></td>
                                    <td><?php echo $apt->username?></td>
                                    <td><?php echo $apt->no_hp?></td>
                                    <td width="250">
                                        <a href="<?php echo base_url().'Admin/Capoteker/edit/'.$apt->id; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Admin/Capoteker/hapus/'.$apt->id; ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm ('Yakin ingin menghapus?');"><i class="fa fa-trash"></i> Hapus</a>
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