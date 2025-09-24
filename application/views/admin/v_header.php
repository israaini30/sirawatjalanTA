<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Puskesmas Magek | Dashboard</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="<?=base_url()?>assets/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/css/fixedColumns.dataTables.min.css">


    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/morris.js/morris.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/jvectormap/jquery-jvectormap.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <header class="main-header">
            <a href="<?php echo base_url().'Admin/CHome/index'; ?>" class="logo">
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
                                    <img src="<?php echo base_url(); ?>assets/dist/img/logo.png" class="img-circle"
                                        alt="User Image">
                                    <p>
                                        PUSKESMAS MAGEK
                                    </p>
                                </li>

                                <li class="user-footer">
                                    <div class="pull-right">
                                        <a href="<?php echo base_url().'Admin/CHome/keluar' ?>"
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
                        <a href="<?php echo base_url().'Admin/CHome' ?>">
                            <i class="fa fa-dashboard"></i>
                            <span>DASHBOARD</span>


                        </a>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>Data Users</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="<?php echo base_url().'Admin/Cpetugas'; ?>"><i class="fa fa-circle-o"></i>
                                    Petugas</a></li>
                            <li><a href="<?php echo base_url().'Admin/Capoteker'; ?>"><i class="fa fa-circle-o"></i>
                                    Apoteker</a></li>
                            <li><a href="<?php echo base_url().'Admin/Cadmin'; ?>"><i class="fa fa-circle-o"></i>
                                    Admin</a></li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-archive"></i>
                            <span>Data Master</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="<?php echo base_url().'Admin/Cpasien'; ?>"><i class="fa fa-circle-o"></i>
                                    Pasien</a></li>
                            <li><a href="<?php echo base_url().'Admin/Cpoliklinik'; ?>"><i class="fa fa-circle-o"></i>
                                    Poliklinik</a></li>
                            <li><a href="<?php echo base_url().'Admin/Cdokter'; ?>"><i class="fa fa-circle-o"></i>
                                    Dokter</a></li>
                            <li><a href="<?php echo base_url().'Admin/Cjadwal'; ?>"><i class="fa fa-circle-o"></i>
                                    Jadwal</a></li>

                            <li><a href="<?php echo base_url().'Admin/Ckk'; ?>"><i class="fa fa-circle-o"></i>
                                    Kartu keluarga</a></li>
                        </ul>
                    </li>
                    <!-- <li>
                        <a href="<?php echo base_url().'Admin/Crekmed/' ?>">
                            <i class="fa fa-files-o"></i>
                            <span>Rekam Medis</span>
                        </a>
                    </li> -->

                    <li>
                        <a href="<?php echo base_url().'Admin/Cpendaftaran' ?>">
                            <i class="fa fa-pencil"></i>
                            <span>Pendaftaran Berobat</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo base_url().'Admin/Cpendaftaran/laporan' ?>">
                            <i class="fa fa-files-o"></i>
                            <span>Laporan Pendaftaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url().'Admin/CHome/ganti_password' ?>">
                            <i class="fa fa-lock"></i>
                            <span>GANTI PASSWORD</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url().'Admin/CHome/keluar' ?>">
                            <i class="fa fa-share"></i>
                            <span>KELUAR</span>
                        </a>
                    </li>
                </ul>
            </section>
        </aside>