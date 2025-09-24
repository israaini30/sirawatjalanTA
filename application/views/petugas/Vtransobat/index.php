<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Petugas/Ctrans_obat/' ?>">
                Transaksi Obat
            </a>
            <small>Data Transaksi Obat</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <!-- <a href="<?= base_url().'Petugas/Ctrans_obat/tambah' ?>"
                    class='btn btn-sm btn-primary pull-left'><i class="fa fa-plus"></i> Transaksi Baru</a> -->
                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">List Transaksi Obat</h3>
                    </div>
                    <div class="box-body">
                        <?PHP Print $this->session->flashdata('ReturnCode');?>

                        <table class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Obat</th>
                                    <th>Resep</th>
                                    <th>Tanggal Transaksi</th>
                                    <th>Jumlah Obat</th>
                                    <th>Aturan Pakai</th>
                                    <!-- <th>Action</th> -->

                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach($trans_obat as $to){
                                    ?>
                                <tr>
                                    <td><?= $no++?></td>
                                    <td><?= $to->id_obat?><br><?= $to->nama_obat?></n>
                                        <?= $to->satuan?></td>
                                    <td><?= $to->nama_pasien?></td>
                                    <td><?= date('d-m-Y',strtotime($to->tgl_transaksi)); ?></td>
                                    <td><?= $to->jumlah_obat?></td>
                                    <td><?= $to->aturan_pakai?></td>
                                    <!-- <td>
                                        <a href="<?= base_url().'Petugas/Ctrans_obat/hapus/'.$to->id_trans; ?>"
                                            class="btn btn-sm btn-warning" onclick="return confirm ('Yakin ingin membatalkan?');"><i class="glyphicon glyphicon-remove"></i>
                                            Batalkan</a>
                                    </td> -->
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