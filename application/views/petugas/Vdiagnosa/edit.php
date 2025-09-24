<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Petugas/Cdiagnosa/' ?>">
                Diagnosa
            </a>
            <small>/Edit Data Diagnosa</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Petugas/Cdiagnosa'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <?php foreach($diagnosa as $dg){ ?>
        <form method="post" action="<?php echo base_url().'Petugas/Cdiagnosa/update'; ?>">
            <div class="form-group">
                <label class="font-weight-bold" for="nama_diagnosa">Nama Diagnosa</label>
                <input type="hidden" value="<?php echo $dg->id_diagnosa; ?>" name="id_diagnosa">
                <input type="text" class="form-control" name="nama_diagnosa" value="<?php echo $dg->nama_diagnosa; ?>"
                    placeholder="Masukkan Nama Diagnosa" required="required">
            </div>

            <input type="submit" class="btn btn-primary" value="Simpan">
        </form>
        <?php } ?>
    </section>

</div>