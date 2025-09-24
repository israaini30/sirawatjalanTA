<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Puskesmas Magek | Dashboard</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- css datatables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">
        
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/morris.js/morris.css">
	<link rel="stylesheet" href="<?=base_url()?>assets/scriptings/sweetalert.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/jvectormap/jquery-jvectormap.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <style>
		.content-wrapper {min-height: 7000px;}
		.btn {border-radius: 0;}
		.form-control {border-radius: 0;}
		.alert {border-radius: 0;}
	</style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <header class="main-header">
            <a href="<?php echo base_url().'Apoteker/CHome'; ?>" class="logo">
                <span class="logo-mini"><b>SIRJ</b></span>
                <span class="logo-lg"><b>SI</b>RawatJalan</span>
            </a>

            <nav class="navbar navbar-static-top">

                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>


                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <img src="<?php echo base_url(); ?>assets/dist/img/logo.png" class="user-image"
                                    alt="User Image">
                                <span class="hidden-xs">Login sebagai :
                                <b><?php echo $this->session->userdata('username'); ?></b></span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="user-header">
                                    <img src="<?php echo base_url(); ?>assets/dist/img/logo.png"
                                        class="img-circle" alt="User Image">
                                    <p>
                                        PUSKESMAS MAGEK
                                    </p>
                                </li>

                                <li class="user-footer">
                                    <div class="pull-left">
                                        <a href="<?php echo base_url().'apoteker/profil' ?>"
                                            class="btn btn-default btn-flat">Profil</a>
                                    </div>
                                    <div class="pull-right">
                                        <a href="<?php echo base_url().'Apoteker/CHome/logout' ?>"
                                            class="btn btn-default btn-flat">Keluar</a>
                                    </div>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </div>
            </nav>
        </header>
        <aside class="main-sidebar">
            <section class="sidebar">
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="<?php echo base_url(); ?>assets/dist/img/logo.png" class="img-circle"
                            alt="User Image">
                    </div>
                    <div class="pull-left info">

                        <p>PUSKESMAS MAGEK</p>
                    </div>
                </div>

                <ul class="sidebar-menu" data-widget="tree">
                    <li class="header">MAIN NAVIGATION</li>
                    <li>
                        <a href="<?php echo base_url().'Apoteker/Chome' ?>">
                            <i class="fa fa-dashboard"></i>
                            <span>DASHBOARD</span>

                        </a>
                    </li>

                    <li>
                        <a href="<?php echo base_url().'Apoteker/Cobat' ?>">
                            <i class="fa fa-adjust"></i>
                            <span>Obat</span>
                        </a>
                    </li>

                    <!-- <li>
                        <a href="<?php echo base_url().'Apoteker/Cresep' ?>">
                            <i class="fa fa-files-o"></i>
                            <span>Resep</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url().'Apoteker/Ctrans_obat' ?>">
                            <i class="fa fa-address-book-o"></i>
                            <span>Transaksi Obat</span>
                        </a>
                    </li> -->
                    <!-- <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>Laporan</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="<?php echo base_url().'Apoteker/Ctrans_obat/laporan_resep'; ?>"><i class="fa fa-circle-o"></i>
                                    Cetak resep</a></li>
                                    <li><a href="<?php echo base_url().'Apoteker/Ctrans_obat/laporan_obat'; ?>"><i class="fa fa-circle-o"></i>
                                    Laporan obat</a></li>
                        </ul>
                    </li> -->

                    <li>
                        <a href="<?php echo base_url().'Apoteker/Ctrans_obat/laporan_obat' ?>">
                            <i class="fa fa-book"></i>
                            <span>Laporan  Obat</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url().'Apoteker/Chome/ganti_password' ?>">
                            <i class="fa fa-lock"></i>
                            <span>GANTI PASSWORD</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url().'Apoteker/Chome/logout' ?>">
                            <i class="fa fa-share"></i>
                            <span>KELUAR</span>
                        </a>
                    </li>
                </ul>
            </section>
        </aside>