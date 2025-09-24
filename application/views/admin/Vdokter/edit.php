<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <a href="<?php echo base_url().'Admin/Cdokter/' ?>">
                Dokter
            </a>
            <small>/Edit Data Dokter</small>
        </h1>
    </section>

    <section class="content">

        <a href="<?php echo base_url().'Admin/Cdokter'; ?>" class="btn btn-sm btn-primary">Kembali</a>

        <br />
        <br />
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Data Dokter</h3>
            </div>
            <div class="box-body">
        <?php foreach($dokter as $dr){ ?>
        <form method="post" action="<?php echo base_url().'Admin/Cdokter/update'; ?>">
            <div class="form-group">
                <label class="font-weight-bold" for="nama_dokter">Nama Lengkap</label>
                <input type="hidden" value="<?php echo $dr->nip; ?>" name="nip">
                <input type="text" class="form-control" name="nama_dokter" value="<?php echo $dr->nama_dokter; ?>"
                    placeholder="Masukkan Nama Lengkap" required="required">
            </div>
            <div class="form-group">
                <label class="font-weight-bold" for="spesialis">Spesialis</label>
                <input type="text" class="form-control" name="spesialis" value="<?php echo $dr->spesialis; ?>"
                    placeholder="Masukkan Spesilis" required="required">
            </div>
            <div class="form-group">
                <label class="font-weight-bold" for="jk">Jenis Kelamin</label>
                <select class="form-control" id="jk" name="jk" value="<?php echo $dr->jk; ?>" required="required">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="font-weight-bold" for="umur">Umur</label>
                <input type="number" class="form-control" name="umur" value="<?php echo $dr->umur; ?>"
                    placeholder="Masukkan umur lahir" required="required">
            </div>
            <div class="form-group">
                <label class="font-weight-bold" for="name">Alamat</label>
                <textarea class="form-control" name="alamat" required="required"
                    placeholder="Alamat..."><?php echo $dr->alamat ?></textarea>
            </div>

            <input type="submit" class="btn btn-primary" value="Simpan">
        </form>
        <?php } ?>
            </div>
        </div>
    </section>

</div>