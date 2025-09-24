<!DOCTYPE html>
<html lang="en">

<head>
    <title>Cetak Kartu Pasien</title>
</head>

<body>
    <style type="text/css">
    .card {
        border: 1px solid #000;
        width: 450px;
    }

    .card-header {
        border-bottom: 1px solid #000;
        text-align: center;
        font-weight: bold;
        padding: 10px;
    }

    .card-body {
        padding: 20px;
        background-image: <?php echo base_url().'assets/images/logo.png';
        ?>;
    }

    #example1 {
        background-image: url(img_flwr.gif), url(paper.gif);
        background-position: right bottom, left top;
        background-repeat: no-repeat, repeat;
        padding: 15px;
    }

    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 0px solid #dddddd;
        text-align: left;
        padding: 8px;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    }
    </style>
    <div class="card">
        <div class="card-header">
            <table>
                <tr>

                    <td width=100><img src="<?php echo base_url(); ?>assets/images/logo.png" width="90" height="90">
                    </td>
                    <td>
                        <center><b>Kartu Berobat Pasien</b>
                            Puskesmas Magek
                    </td>
                    </center>
                </tr>
            </table>

        </div>
        <div id="ex" class="card-body">
            <div class="container">
                <table class="table table-borderless table-sm fs-2">
                    <?php
                    $no = 1;
                    foreach($pasien as $psn){
                    ?>
                    <tr>
                        <td>No. RM</td>
                        <td>:</td>
                        <td><?php echo $psn->no_rm; ?></td>
                    </tr>
                    <tr>
                        <td>Nama Pasien</td>
                        <td>:</td>
                        <td><?php echo $psn->nama_pasien; ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Lahir</td>
                        <td>:</td>
                        <td><?php echo $psn->tgl_lahir; ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><?php echo $psn->alamat; ?></td>
                    </tr>
                    <?php
                    }
                    ?>
                </table>

            </div>
        </div>
    </div>
    <script type="text/javascript">
    window.print();
    </script>

</body>

</html>