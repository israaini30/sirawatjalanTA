<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Pages
            <small>Laporan Pemeriksaan Pasien Rawat Jalan</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-12">

                <br />
                <br />

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Laporan Pemerikaan</h3>
                    </div>
                    <div class="box-body">
                        <div class="card">
                            <div class="card-header text-center">
                                <h6>Filter berdasarkan tanggal</h6>
                            </div>
                            <div class="card-body">
                                <form action="">
                                    <div class="form-group">
                                        <label for="tgl_mulai" class="font-weight-bold">Tanggal mulai periksa</label>
                                        <input type="date" class="form-control" name="tgl_mulai"
                                            placeholder="masukkan tanggal mulai daftar">
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_sampai" class="font-weight-bold">Tanggal sampai periksa</label>
                                        <input type="date" class="form-control" name="tgl_sampai"
                                            placeholder="masukkan tanggal sampai daftar">
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold" for="poliklinik">poliklinik</label>
                                        <select name="poliklinik" class="form-control">
                                            <option value="">- Pilih poliklinik</option>
                                            <?php foreach($poliklinik as $pl){ ?>
                                            <option value="<?php echo $pl->id_poli; ?>"><?php echo  $pl->nama_poli; ?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold" for="jenis_kartu">Jenis Kartu</label>
                                        <select class="form-control" id="jenis_kartu" name="jenis_kartu"
                                            required="required">
                                            <option value="">--Pilih jenis kartu--</option>
                                            <option value="UMUM">UMUM</option>
                                            <option value="BPJS">BPJS</option>
                                            <option value="GRATIS">GRATIS</option>
                                        </select>
                                    </div>

                                    <input type="submit" class="btn btn-primary" value="Filter">
                                </form>
                            </div>
                        </div>

                        </br>
                        <?php
                            // membuat tombol cetak jika data sudah di filter
                            if(isset($_GET['tgl_mulai']) && isset($_GET['tgl_sampai']) &&isset($_GET['poliklinik']) && isset($_GET['jenis_kartu'])){
                                $mulai = $_GET['tgl_mulai'];
                                $sampai = $_GET['tgl_sampai'];
                                $poliklinik=$_GET['poliklinik'];
                                $jenis_kartu=$_GET['jenis_kartu'];
                        ?>
                        <a class='btn btn-primary' target="_blank"
                            href='<?php echo
                            base_url().'Kepala/Claporan/pemeriksaan_cetak/?tgl_mulai='.$mulai.'&tgl_sampai='.$sampai.'&poliklinik='.$poliklinik.'&jenis_kartu='.$jenis_kartu ?>'><i
                                class='fa fa-print'></i>
                            CETAK</a>
                        <?php
                        }
                        ?>
                        </br>
                        </br>
                        <div class="box-">

                            <table class="table table-bordered table-striped table-hover table-datatable"
                                id="dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>ID Daftar</th>
                                        <th>Nama Poli</th>
                                        <th>Tanggal periksa</th>
                                        <th>Tensi</th>
                                        <th>Diagnosa</th>
                                        <th>terapi</th>
                                        <th>tindakan</th>
                                        <th>Rujuk</th>
                                        <th>Dokter</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                    $no = 1;
                    foreach($pemeriksaan as $pmr){
                        ?>
                                    <tr>
                                        <td><?= $no++?></td>
                                        <td><?=$pmr->id_daftar?><br><?= $pmr->nama_pasien?></td>
                                        <td><?=$pmr->nama_poli?></td>
                                        <td><?= $pmr->tgl_periksa?></td>
                                        <td><?= $pmr->tensi?></td>
                                        <td><?= $pmr->nama_diagnosa?></td>
                                        <td><?= $pmr->terapi?></td>
                                        <td><?= $pmr->tindakan?></td>
                                        <td>
                                        <?php 
                                                if($pmr->status  == "1"){
                                                    echo"<span class='label label-info' style='font-weight: 700;'><b> tidak </b></span>";
                
                                                }else if($pmr->status =="2"){
                                                    echo"<span class='label label-info' style='font-weight: 700;'><b> ya</b></span>";
                
                                                }else if($pmr->status =="4"){
                                                    echo"<span class='label label-primary' style='font-weight: 700;'><b> tidak </b></span>";
                
                                                }
                                                ?>
                                        </td>
                                        <td><?= $pmr->nama_dokter?><br><?= $pmr->spesialis?></td>
                                        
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