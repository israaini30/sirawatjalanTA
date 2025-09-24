<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laporan pemeriksaan rawat jalan</title>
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
            <center><b>Laporan Pemeriksaan Pasien<br>Rawat Jalan Tingkat Pertama (RJTP)</b>
            </center>
        </td>
    </tr>
</table>
<tb>
    <table align="center">
        <tr>
            <td width="680" heigh="900">
                <table align="center">

                    <tr>
                        <td width=20%>
                            Nama Faskes</b><br>
                        </td>
                        <td width=1%>:</td>
                        <td>Puskesmas Magek/&nbsp;<b>Poli <?=$totaljk->nama_poli ;?></td>
                    </tr>

                    <tr>
                        <td width=20%>
                            Kunjungan</b><br>
                        </td>
                        <td width=1%>:</td>
                        <td><b> <?=$totaljk->jenis_kartu ;?></td>
                    </tr>
                    <tr>
                        <td></td>
                    </tr>
                </table>
                <table style=" border-collapse: collapse;" border="1px"
                    class="table table-bordered table-striped table-hover table-datatable" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal periksa</th>
                            <th>Nama/No Daftar</th>
                            <th>Umur</th>
                            <th>JK</th>
                            <th>Tensi</th>
                            <th>Diagnosa</th>
                            <th>Terapi</th>
                            <th>Tindakan</th>
                            <th>Rujuk</th>
                            <th>Dokter</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                    $no = 1;
                    foreach($pemeriksaan as $pmr){
                        ?>
                        <tr>
                            <td><?= $no++?></td>
                            <td><?= $pmr->tgl_periksa?></td>
                            <td><?= $pmr->nama_pasien?><br><?=$pmr->id_daftar?></td>
                            <td><?= $pmr->umur?></td>
                            <td><?= $pmr->jk?></td>
                            <td><?= $pmr->tensi?></td>
                            <td><?= $pmr->nama_diagnosa?></td>
                            <td><?= $pmr->terapi?></td>
                            <td><?= $pmr->tindakan?></td>
                            <td>
                                <?php 
                                  if($pmr->status== "1"){
                                            
                                    echo"<span >-</span>";
                                }else if($pmr->status=="2"){
                                    echo"<span >Ya </span>";

                                }else if($pmr->status=="4"){
                                    echo"<span >-</span>";
                                }
                                ?>
                            </td>
                            <td><?= $pmr->nama_dokter?><br><?= $pmr->spesialis?></td>

                        </tr>
                        <?php 
                    }
                    ?>
                    </tbody>
                   
                    <tr>
                      
                        <td colspan="2"><b>pemeriksaan perempuan <b></td>
                        <td>:</td>
                        <td colspan="3"><b><?= $totaljk->jk;?> Orang<b></td>
                    </tr>
                    <tr>
                        <td colspan="2"><b>pemeriksaan Laki-laki <b></td>
                        <td>:</td>
                        <td colspan="3"><b><?= $totaljk->jkl;?> Orang<b></td>
                    </tr>
                    <tr>
                        <td colspan="2"><b>Total Pemeriksaan <b></td>
                        <td>:</td>
                        <td colspan="3"><b><?= $totaljk->id_periksa;?> Orang<b></td>
                        
                       
                    </tr>
                    <tr>
                        <td colspan="2"><b>Total Rujuk <b></td>
                        <td>:</td>
                        <td colspan="3"><b><?= $totaljk->status;?> Orang<b></td>
                        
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
                <center><u> Afnaldi Skm </u></center>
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