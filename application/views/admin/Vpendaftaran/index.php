<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cpendaftaran/' ?>">
                Pendaftaran Berobat Pasien
            </a>
            <small>/Data Pendaftaran Berobat Pasien</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <a href="<?php echo base_url().'Admin/Cpendaftaran/tambah' ?>"
                    class='btn btn-sm btn-primary pull-left'><i class="fa fa-plus"></i> Pendaftaran Baru</a>

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Data Pendaftaran Berobat Pasien</h3>
                    </div>
                    <div class="box-body">
                    <?PHP Print $this->session->flashdata('ReturnCode');?>
                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Id Daftar</th>
                                    <th> Pasien</th>
                                    <th> Poli</th>
                                    <th>Tgl kunjungan</th>
                                    <!-- <th>Keluhan</th> -->
                                    <th>Pembayaran</th>
                                    <th>Jenis kartu</th>
                                    <th>Petugas</th>
                                    <th>Status</th>
                                    <th width="1%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                    $no = 1;
                    foreach($pendaftaran as $pdf){
                        ?>
                                <tr>
                                    <td><?php echo $no++?></td>
                                    <td><?php echo $pdf->id_daftar?></td>
                                    <td><?php echo $pdf->no_rm?> <br> <?php echo $pdf->nama_pasien?></td>
                                    <td><?php echo $pdf->nama_poli?></td>
                                    <td><?php echo date('d-m-Y',strtotime($pdf->tgl_kunjungan)); ?></td>
                                    <!-- <td><?php echo $pdf->keluhan?></td> -->
                                    <td><?php echo $pdf->pembayaran?></td>
                                    <td><?php echo $pdf->jenis_kartu?></td>
                                    <td><?php echo $pdf->nama?></td>
                                    <td>

                                        <?php 
                                            if($pdf->pendaftaran_status == "1"){
                                            
                                                echo"<span class='label label-danger' style='font-weight: 700;'><b> BELUM DI-PERIKSA </b></span>";
                                            }else if($pdf->pendaftaran_status=="2"){
                                                echo"<span class='label label-success' style='font-weight: 700;'><b> TELAH DI-DIPERIKSA </b></span>";

                                            }
                                        ?>
                                    </td>
                                    <td width="250">
                                        <!-- <?php
                                            if($pdf->pendaftaran_status=='1'){  
                                            echo "-";
                                            }else if($pdf->pendaftaran_status=='2'){
                                                echo "-";
                                                }
                                                else if($pdf->pendaftaran_status=='3'){
                                        ?>
                                        <a href="<?php echo base_url().'Admin/Cpendaftaran/tambah/'.$pdf->id_daftar;?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Surat</a>
                                        <?php
                                            }
                                            ?> -->
                                        <a href="<?php echo base_url().'Admin/Cpendaftaran/edit/'.$pdf->id_daftar; ?>"
                                            class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> </a>
                                        <a href="<?php echo base_url().'Admin/Cpendaftaran/hapus/'.$pdf->id_daftar; ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm ('Yakin ingin menghapus?');"><i class="fa fa-trash"></i> </a>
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