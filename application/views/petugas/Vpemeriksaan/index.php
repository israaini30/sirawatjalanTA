<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a href="<?php echo base_url().'Petugas/Cpemeriksaan/' ?>">
                Pemeriksaan
            </a>
            <small>Data Pemeriksaan</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Petugas/Cpemeriksaan/tambah' ?>"
                    class='btn btn-sm btn-primary pull-left'><i class="fa fa-plus"></i> Pemeriksaan Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Pemeriksaan</h3>
                    </div>
                    <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>


                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Daftar</th>
                                    <th>Pasien</th>
                                    <th>Tanggal periksa</th>
                                    <th>Tensi</th>
                                    <th>Diagnosa</th>
                                    <th>tindakan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($pemeriksaan as $pmr){
                        ?>
                                <tr>
                                    <td><?= $no++?></td>
                                    <td><?=$pmr->id_daftar?></td>
                                    <td><?= $pmr->nama_pasien?></td>
                                    <td><?= date('d-m-Y',strtotime($pmr->tgl_periksa)); ?></td>
                                    <td><?= $pmr->tensi?></td>
                                    <td><?= $pmr->nama_diagnosa?></td>
                                    <td>
                                        <?php 
                                if($pmr->status == "1"){
                                   
                                    
                                    echo"<span class='label label-info' style='font-weight: 700;'><b> RESEP </b></span>";

                                }else if($pmr->status=="2"){
                                    echo"<span class='label label-primary' style='font-weight: 700;'><b> RUJUK </b></span>";

                                }else if($pmr->status=="3"){
                                    echo"<span class='label label-primary' style='font-weight: 700;'><b> RUJUK </b></span>";

                                }else if($pmr->status=="4"){
                                    echo"<span class='label label-success' style='font-weight: 700;'><b> SELESAI </b></span>";

                                }
                                ?>
                                    </td>
                                    <!-- <td>
                                        <?php 
                                            if($pmr->status=='2'){ 
                                                echo "-";
                                            }else if($pmr->status=='1'){ 
                                        ?>
                                            <a href="<?php echo base_url().'petugas/Cresep/' ?>"class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Resep</a>
                                        <?php 
                                        } 
                                        ?>
                                    </td> -->
                                    <td>
                                        <a href="<?= base_url().'Petugas/Cpemeriksaan/edit/'.$pmr->id_periksa; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> </a>
                                        <a href="<?php echo base_url().'Petugas/Cpemeriksaan/hapus/'.$pmr->id_periksa; ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm ('Yakin ingin menghapus?');"><i class="fa fa-trash"
                                                ></i> </a>
                                        <a href="<?php echo base_url().'Petugas/Cpemeriksaan/detail/'.$pmr->id_periksa; ?>"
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