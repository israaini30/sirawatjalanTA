<!DOCTYPE html>
<html lang="en">

<head>
    <title>Cetak Kartu Resep Pasien</title>
</head>

<body>
    <style type="text/css">
    .card {
        border: 1px solid #000;
        width: 450px;
        align-items: center;
        align-self: center;
    }

    .card-header {
        border-bottom: 1px solid #000;
        text-align: center;
        font-weight: bold;
        padding: 10px;
    }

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


    .card-body {
        padding: 20px;
    }
    </style>
    <div class="card" align="center">
        <div class="card-header">
            <table>
                <td width=100><img src="<?php echo base_url(); ?>assets/images/logo.png" width="90" height="90"></td>
                <td>
                    <center>
                        <h2>Pukesmas Magek</h2>
                        Kartu Resep Pasien
                    </center>
                </td>
            </table>

        </div>
        <div class="card-body">
            <div class="container">
                <table class="table table-borderless table-sm fs-2">
                    <?php
                    $no = 1;
                    foreach($ambilperiksa as $psn){
                    ?>
                    <tr width="20%">
                        <td>Pendaftaran</td>
                        <td>:</td>
                        <td><?php echo $psn->id_pendaftaran; ?></td>
                    </tr>
                    <tr>
                        <td>No Rm:</td>
                        <td>:</td>
                        <td><?php echo $psn->no_rm; ?></td>
                    </tr>

                    <tr>
                        <td>No KK:</td>
                        <td>:</td>
                        <td><?php echo $psn->no_kk; ?></td>
                    </tr>
                    <tr>
                        <td>Nama Pasien:</td>
                        <td>:</td>
                        <td><?php echo $psn->nama_pasien; ?></td>
                    </tr>
                    
                    <tr>
                        <td>Tanggal Kunjungan</td>
                        <td>:</td>
                        <td><?php echo $psn->tgl_kunjungan; ?></td>
                    </tr>

                    <tr>
                        <td>Diagnosa:</td>
                        <td>:</td>
                        <td><?php echo $psn->nama_diagnosa; ?></td>
                    </tr>
                    <tr>
                        <td>Nama Dokter</td>
                        <td>:</td>
                        <td><?php echo $psn->nama_dokter; ?></td>
                    </tr>
                    <?php
                    }
                    ?>
                </table>
                <table class="table table-borderless table-sm fs-2">

                    <tr width="20%">
                        <td><b>OBAT</b></td>                                    
                    </tr>

                </table>


                <table border="1">

                    <tr>
                        <th>no</th>
                        <th>Obat</th>
                        <th>Jumlah Obat</th>
                        <th>Aturan Pakai</th>

                    </tr>
                    <?php
                    $no = 1;
                    foreach($trans_obat as $psn){
                    ?>
                    <tr>
                        <td><?= $no++?></td>
                        <td><?= $psn->nama_obat?><br><?= $psn->satuan?></td>
                        <td><?= $psn->jumlah_obat?></td>
                        <td><?= $psn->aturan_pakai?></td>
                    </tr>
                    <?php
                    }
                    ?>
                    <tr>
                        <td colspan="3" rowspan="1" style="padding:25px;">Total jenis obat</td>
                        <td><b><?= $banyak->obat_id;?><b></td>
                    </tr>
                </table>

            </div>
        </div>
    </div>
    <script type="text/javascript">
    window.print();
    </script>

</body>

</html>