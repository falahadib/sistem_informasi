<?php
include '../config/koneksi.php';

// ambil data laporan + hpp
$data = mysqli_query($conn, "
    SELECT laporan.*, hpp.total_hpp 
    FROM laporan 
    JOIN hpp ON laporan.id_hpp = hpp.id_hpp
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan HPP</title>

    <style>
        body {
            font-family: Arial;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        h2, h3 {
            margin: 0;
        }

        hr {
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        .ttd {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>

<body onload="window.print()">

<div class="header">
    <h2>Rumah Edukasi Kenanga</h2>
    <h3>Laporan Harga Pokok Produksi (HPP)</h3>
    <hr>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Total HPP</th>
    </tr>

    <?php 
    $no = 1;
    while($d = mysqli_fetch_assoc($data)) { 
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['tanggal']; ?></td>
        <td>Rp <?= number_format($d['total_hpp'],0,',','.'); ?></td>
    </tr>
    <?php } ?>

</table>

<div class="ttd">
    <p>Indramayu, <?= date('d-m-Y'); ?></p>
    <br><br><br>
    <p>______________________</p>
    <p>Penanggung Jawab</p>
</div>

</body>
</html>