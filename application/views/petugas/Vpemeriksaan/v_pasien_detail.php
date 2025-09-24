<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4>Detail Data Pasien </h4>
    </div>
    <div class="card-body">
      <a href="<?php echo base_url().'petugas/pemeriksaan' ?>" class='btn btn-sm btn-light btn-outline-dark pull-right'><i class="fa fa-arrow-left"></i> Kembali</a>
      <br/>
      <br/>
      <?php foreach($pasien as $psn){ ?>  
                <div class="card-body">
                    <h5 class="card-title"><?php echo $psn->no_rm; ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?php echo $psn->nama_pasien; ?> </h6>
                    <table>
                        <tr>
                            <td width="14%">No. KK</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->no_kk; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Tempat Lahir</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->tempat_lahir; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Tanggal Lahir</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->tgl_lahir; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">jenis kelamin</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->jk; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Umur</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->umur; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Tinggi Badan</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->tinggi_badan; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Berat badan</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->berat_badan; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Gol Darah</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->gol_darah; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Agama</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->agama; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Alamat</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->alamat; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Pekerjaan</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->pekerjaan; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Jenis kartu</td>
                            <td width="2%">:</td>
                            <td><?php echo $psn->jenis_kartu; ?></td>
                        </tr>
                        
                        <tr>
                            <td>Gol arah</td>
                            <td>:</td>
                            <td><?php echo $psn->gol_darah; ?></td>
                        </tr>
                    </table>
                    
                <?php } ?> 

    </div>
  </div>
</div>