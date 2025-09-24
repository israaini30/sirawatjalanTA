<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laporan pendaftaran untuk rawat jalan</title>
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
</head>
<table align="center" width="700">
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
    </tr>
</table>
<table align="center">

    <tr>
        <td>
            <center><b>Laporan Pelayanan Kunjungan Sakit<br>Rawat Jalan Tingkat Pertama (RJTP)</b>
            </center>
        </td>
    </tr>
    <!-- <tr>
        <td>Periode</td>
        <td>:</td>
        <?php
        foreach ($trans_obat as $to) {
            ?>
        }
        <td width="600"><?= $to->tgl_transaksi?></td>
        <?php
        }
        ?>

    </tr> -->
</table>
<tb>
    <table align="center">
        <tr>
            <td width="680" heigh="900">
                <!-- <style type="text/css">
        table{
        border-collapse: collapse;
        }
        table th,td{
        border: 1px solid #000;
        }
    </style> -->

                <table style=" border-collapse: collapse;" border="1px"
                    class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                    <tr>
                        <th width="1%">No</th>
                        <th>Id Pendaftaran</th>
                        <th>Tgl kunjungan</th>
                        <th>Nama/No.RM</th>
                        <th>Umur</th>
                        <th>Jenis kartu</th>
                        <th> Poli Tujuan</th>
                        <th>Petugas</th>
                    </tr>

                    <?php 
                    $no = 1;
                    foreach($pendaftaran as $pdf){
                        ?>
                    <tr>
                        <td><?php echo $no++?></td>
                        <td><?php echo $pdf->id_daftar?></td>
                        <td><?php echo date('d-m-Y',strtotime($pdf->tgl_kunjungan)); ?></td>
                        <td><?php echo $pdf->nama_pasien?>/ <br> <?php echo $pdf->no_rm?></td>
                        <td><?php echo $pdf->umur?></td>
                        <td><?php echo $pdf->jenis_kartu?></td>
                        <td><?php echo $pdf->nama_poli?></td>
                        <td><?php echo $pdf->nama?></td>
                    </tr>

                    <?php 
                    }
                    ?>
                    <!-- <tr>
                        <td colspan="9" rowspan="1" style="padding:25px;"><b>Total Pembayaran</b></td>
                        <td><b><?= $total_bayar->pembayaran;?><b></td>
                    </tr> -->
                    <tr>
                        <td colspan="4" rowspan="1" style="padding:25px;"><b>Total Pendaftar</b></td>
                        <td><b><?= $total_pendaftaran->id_daftar;?> Orang<b></td>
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
                <center><u> Rinaldi Skm </u></center>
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