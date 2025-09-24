<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Ganti Password
            <small>Ubah password anda</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-lg-6">

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Ganti Password</h3>
                    </div>
                    <div class="box-body">

                        <?php 
						if(isset($_GET['alert'])){
							if($_GET['alert'] == "sukses"){
								echo "<div class='alert alert-success'>Password telah diubah!</div>";
							}else if($_GET['alert'] == "gagal"){
								echo "<div class='alert alert-danger'>Maaf, password lama yang anda masukkan salah!</div>";
							}
						}
						?>

                        <?php echo validation_errors(); ?>
                        <form method="post" action="<?php echo base_url().'Admin/CHome/ganti_password_aksi'; ?>">
                            <div class="form-group">
                                <label class="font-weight-bold" for="password_baru">Password Baru</label>
                                <input type="password" class="form-control" name="password_baru"
                                    placeholder="Masukkan password baru">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold" for="password_ulang">Ulangi Password Baru</label>
                                <input type="password" class="form-control" name="password_ulang"
                                    placeholder="Ulangi password baru">
                            </div>

                            <input type="submit" class="btn btn-primary" value="Ubah Password">
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </section>

</div>