<!DOCTYPE html>
<html lang="en">

<head>

    <title>Rekam medis</title>
    <style>
    /* table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid #000000;
        text-align: left;
        padding: 4px;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    } */
    .jw-table {
        border: #000000 1px solid;
    }

    .jw-table th {
        text-align: left;
        background: #ffffff;
        padding: 8px;
    }

    .jw-table td {
        border-bottom: #000000 1px solid;
        padding: 8px;
    }

    @media screen and (max-width: 900px) and (min-width: 550px) {
        .priority-5 {
            display: none;
        }
    }

    @media screen and (max-width: 550px) {
        .priority-5 {
            display: none;
        }

        .priority-4 {
            display: none;
        }
    }

    @media screen and (max-width: 300px) {
        .priority-5 {
            display: none;
        }

        .priority-4 {
            display: none;
        }

        .priority-3 {
            display: none;
        }

        .priority-2 {
            display: none;
        }

    }
    </style>
</head>
<table align="center" width="700">
    <tr>
        <td width=100><img src="<?php echo base_url(); ?>assets/images/agamm.jpg" width="70" height="70"></td>
        <td>
            <center>
                <font size="3"><b>DINAS KESEHATAN KABUPATEN AGAM</b></font><br>
                <font size="6"><b>PUSKESMAS MAGEK</b></font><br>
                <font size="2"><i>Jl. Raya Bukittinggi - Magek Telp(0752) 81007211 Kode Pos 26153 <br>
                        Email hc.magek@gmail.com</i></f ont>
            </center>
        </td>
        <td width=100><img src="<?php echo base_url(); ?>assets/images/logo.png" width="70" height="70"></td>

    </tr>
    <tr>
        <td colspan="3">
            <hr style="border: #000000 1px solid">
            <hr style="color: #000000 ">
        </td>
    </tr>
</table>

<?php foreach($pasien as $psn){ ?>
<table align="right">

    <tr>
        <td></td>
        <td width=15%>
            NO RM</b><br>
        </td>
        <td width=1%>:</td>
        <td width=30%><?php echo $psn->no_rm; ?></td>

    </tr>

    <tr>
        <td></td>
        <td width=15%>
            HP</b><br>
        </td>
        <td width=1%>:</td>
        <td width=30%><?= $psn->no_hp;?></td>
    </tr>
    <tr>
        <td></td>
        <td width=15%>
            NIK</b><br>
        </td>
        <td width=1%>:</td>
        <td width=30%><?php echo $psn->nik;?></td>
    </tr>
</table>
<?php } ?>
<th></th>
<br>
<br>
<br>

<table align="center">
    <tr>
        <td>
            <center>
                <font size="5"><b><u>STATUS RAWAT JALAN</u></b></font><br>
            </center>
        </td>
    </tr>
</table>
<?php foreach($pasien as $psn){ ?>
<table align="center">
    <tr>
        <td width="680" heigh="900">
            <table align="center">
                <tr>
                    <td width=20%>
                        NAMA</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td><?php echo $psn->nama_pasien; ?> &nbsp; (<?php echo $psn->jk; ?>) </td>
                    <td width=20%>
                        TGL LAHIR</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td><?php echo $psn->tgl_lahir; ?></td>
                </tr>

                <tr>
                    <td width=20%>
                        NO KK</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td><?php echo $psn->no_kk;?></td>
                    <td width=20%>
                        UMUR</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td><?php echo $psn->umur; ?> </td>
                </tr>
                <tr>
                    <td width=20%>
                        PEKERJAAN</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td><?php echo $psn->pekerjaan; ?></td>
                    <td width=20%>
                        AGAMA</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td><?php echo $psn->agama; ?></td>
                </tr>
                <tr>
                    <td width=20%>
                        ALAMAT</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td><?php echo $psn->alamat; ?></td>
                    <td width=20%>
                        KUNJUNGAN</b><br>
                    </td>
                    <td width=1%>:</td>
                    <td>UMUM</td>
                </tr>
                <tr>
                    <td colspan="6">
                        <hr style="border: #000000 1px solid">
                        <hr style="color: #000000 ">
                    </td>
                </tr>

            </table>
            <?php } ?>

            <table style=" border-collapse: collapse;" border="1px" class="jw-table" id="dataTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Anamnesa/Pemeriksaan fisik</th>
                        <th>Diagnosa/Terapi</th>
                        <th>Pengobatan</th>
                        <th>Penyuluhan</th>
                        <th>Paraf</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($psn as $rm){
                        ?>
                    <tr>
                        <td><?= $no++?></td>
                        <!-- <td><?php echo $rm->tgl_periksa?></td>
                        <td><?php echo $rm->anamnesa?></td>
                        <td><?php echo $rm->nama_diagnosa?> / <?php echo $rm->terapi?></td>
                        <td>
                            <?php echo $rm->nama_obat?>
                        </td>
                        <td><?php echo $rm->ket?></td> -->

                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <?php 
                    }
                    ?>
                </tbody>
            </table>

        </td>
    </tr>
    <tr>
        <td width="680" heigh="900"></td>

    </tr>

</table>

<body>


    <script type="text/javascript">
    window.print();
    </script>

</body>

</html>