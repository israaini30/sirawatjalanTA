<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Petugas/Cdiagnosa/' ?>">
                Diagnosa
            </a>
            <small>/Data Diagnosa</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Petugas/Cdiagnosa/tambah' ?>"
                    class='btn btn-sm btn-primary pull-left'><i class="fa fa-plus"></i> Diagnosa Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Diagnosa</h3>
                    </div>
                    <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>


                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th>Nama</th>
                                    <th width="28%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach($diagnosa as $dg){
                                  ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $dg->nama_diagnosa; ?></td>
                                    <td>
                                        <a href="<?php echo base_url().'Petugas/Cdiagnosa/edit/'.$dg->id_diagnosa; ?>"
                                            class="btn btn-sm btn-warning"><i class="fa fa-wrench"></i> Edit</a>
                                        <a href="<?php echo base_url().'Petugas/Cdiagnosa/hapus/'.$dg->id_diagnosa; ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm ('Yakin ingin menghapus?');"><i class="fa fa-trash" ></i> Hapus</a>
                                        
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