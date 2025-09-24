<!DOCTYPE html>
<html lang="en">

<head>
    <style>
    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    }
    </style>
    <title>Laporan pendaftaran pengeluaran obat untuk rawat jalan</title>
</head>
<table type="none" align="center" width="700">
    <tr>
        <td width=100><img src="<?php echo base_url(); ?>assets/images/agamm.jpg" width="70" height="70"></td>
        <td>
            <center>
                <font size="4"><b>DINAS KESEHATAN KABUPATEN AGAM</b></font><br>
                <font size="5"><b>PUSKESMAS MAGEK</b></font><br>
                <font size="2"><i>Jl. Raya Bukittinggi - Magek Telp(0752) 81007211 Kode Pos 26153 <br>
                        Email hc.magek@gmail.com</i></f ont>
            </center>
        </td>
        <td width=100><img src="<?php echo base_url(); ?>assets/images/logo.png" width="70" height="70"></td>

    </tr>
    <tr>
        <td colspan="3">
            <hr>
        </td>
        <hr>
        </td>
    </tr>
</table>
<table align="center">

    <tr>
        <td>
            <center><b>Laporan Transaksi Obat untuk Rawat Jalan</b></center>
        </td>
    </tr>
</table>
<tb>
    </table>
    <table align="center">

        <tr>
            <td width= 20%>
                Nama Obat</b><br>
            </td>
            <td width=1%>:</td>
            <td><b> <?=$namaobat->nama_obat ;?></td>
        </tr>
        <tr>
            <td width= 20%>
                Satuan</b><br>
            </td>
            <td width=1%>:</td>
            <td><b> <?=$namaobat->satuan ;?></td>
        </tr>
       
    </table>


    <table align="center">
        <tr>
            <td width="680" heigh="900">
                <table style=" border-collapse: collapse;" border="1px"
                    class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                    <thead>
                        <tr text-align=center;>
                            <th>No</th>
                            <th>Pasien</th>
                            <th>Tanggal Transaksi</th>
                            <th>Jumlah Obat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                    $no = 1;
                    foreach($trans_obat as $to){
                        ?>
                        <tr text-align=center;>
                            <td><?= $no++?></td>
                            <td><?= $to->no_rm?>&nbsp;<?= $to->nama_pasien?></td>
                            <td><?= $to->tgl_transaksi?></td>
                            <td><?= $to->jumlah_obat?></td>
                        </tr>
                        <?php 
                    }
                    ?>
                    </tbody>
                    <tr>
                        <td colspan="3" rowspan="1" style="padding:25px;">Total Obat Keluar</td>
                        <td><b><?= $total->jumlah_obat;?> &nbsp; <?=$namaobat->satuan ;?><b></td>
                    </tr>
                </table>

            </td>
        </tr>
        <tr>
            <td width="680" heigh="900"></td>

        </tr>

    </table>
    <br>
    <br>
    <br>
    <br>
    <table align="center">
        <tr>
            <td>
                <center>Kepala Puskesmas</center>
            </td>
        </tr>
        <tr>
            <td height="50"></td>
        </tr>
        <tr>
            <td>
                <center><u> Afnaldi .Skm </u></center>
            </td>
        </tr>
        <tr>
            <td>
                <center>Nip. 00112 01888 1121299</center>
            </td>
        </tr>

    </table>


    <body>


        <script type="text/javascript">
        window.print();
        </script>

    </body>

</html>