<div class="content-wrapper">
	<section class="content-header">
		<h1>
        <a href="<?php echo base_url().'Admin/CPasien/' ?>">
                Pemeriksaan
            </a>
			<small>Detail Data Pemeriksaan</small>
		</h1>
	</section>

	<section class="content">

		<a href="<?php echo base_url().'Petugas/Cpemeriksaan'; ?>" class="btn btn-sm btn-primary">Kembali</a>

		<br/>
        <br/>
        <?php foreach($pemeriksaan as $pmr){ ?>  
                <div class="card-body">
                    <h5 class="card-title"><?php echo $pmr->id_periksa; ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?php echo $pmr->id_pendaftaran; ?> </h6>
                    <table>
                        <tr>
                            <td width="14%">tgl_periksa</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->tgl_periksa; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Tensi</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->tensi; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Anamnesa</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->anamnesa; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Diagnosa</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->diagnosa_id; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Terapi</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->terapi; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Tindakan</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->tindakan; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Keterangan</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->ket; ?></td>
                        </tr>
                        <tr width="20%">
                            <td width="14%">Status</td>
                            <td width="2%">:</td>
                            <td><?php echo $pmr->status; ?></td>
                        </tr>
                     
                    </table>
                    
                <?php } ?> 


	</section>

</div>

