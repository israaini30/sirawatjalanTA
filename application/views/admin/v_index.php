
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Dashboard
            <small>Control panel</small>
        </h1>
    </section>
    <section class="content">
        <div class="jumbotron text-center">
            <div class="col-sm-12 mx-auto">
                <h1>Selamat datang!</h1>
              
                <p>Ini merupakan sistem informasi Rawat Jalan
                    <b>PuskesmasMagek</b>.
                </p>
                <p>
                <p class="intro-subtitle"><span class="text-slider-items"><marquee behavior="" direction="">Selamat Datang di Puskesmas Magek</marquee></span><strong class="text-slider"></strong></p>
                Anda telah login sebagai <b><?php echo $this->session->userdata('username'); ?></b>
                </p>
            </div>
        </div>
        <br><br>


        <div class="row">
            <div class="col-lg-12">

                <div class="box box-primary">

                    <div class="box-header">
                        <h3 class="box-title"></h3>
                    </div>
                    <div class="row">

                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-aqua">
                                <div class="inner">
                                    <h3><?php echo $this->Mlogin->get_data('pendaftaran')->num_rows(); ?></h3>

                                    <p>Jumlah Pendaftaran</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-android-list"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-green">
                                <div class="inner">
                                    <h3><?php echo $this->Mlogin->get_data('obat')->num_rows(); ?></h3>

                                    <p>Jumlah Obat</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-android-document"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-red">
                                <div class="inner">
                                    <h3><?php echo $this->Mlogin->get_data('pasien')->num_rows(); ?>
                                        <div class="pull-right">
                                    </h3>

                                    <p>Jumlah Data Pasien</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-pie-graph"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-yellow">
                                <div class="inner">
                                    <h3><?php echo $this->Mlogin->get_data('trans_obat')->num_rows(); ?></h3>

                                    <p>Data Transaksi</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-person-add"></i>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- <div class="box-body chat" id="chat-box">
                        Anda berhasil Login. <br />
                        anda login sebagai <br />
                        Username : <?php echo $this->session->userdata('username') ?> <br />
                        Level : <?php echo $this->session->userdata('level') ?>
                        <br />
                        id pengguna : <?php echo $this->session->userdata('id')?> <br />
                    </div> -->

                </div>
            </div>
        </div>
    </section>
</div>