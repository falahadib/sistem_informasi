<?php
include '../config/koneksi.php';

$bahan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah * harga) as total FROM bahan_baku"));
$tk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(honor) as total FROM tenaga_kerja"));
$oh = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_biaya) as total FROM biaya_overhead"));

$total_bahan = $bahan['total'] ?? 0;
$total_tk = $tk['total'] ?? 0;
$total_oh = $oh['total'] ?? 0;

$total_hpp = $total_bahan + $total_tk + $total_oh;

if (isset($_POST['simpan'])) {
    $id = "HPP" . rand(100,999);

    mysqli_query($conn, "INSERT INTO hpp VALUES(
        '$id',
        NULL,
        NULL,
        NULL,
        '$total_bahan',
        '$total_tk',
        '$total_oh',
        '$total_hpp'
    )");

    mysqli_query($conn, "INSERT INTO laporan VALUES(
        NULL,
        '$id',
        NOW(),
        '$total_hpp'
    )");

    echo "Data berhasil disimpan!";
}
?>

<h2>Perhitungan HPP</h2>

<p>Total Bahan: <?= $total_bahan; ?></p>
<p>Total Tenaga Kerja: <?= $total_tk; ?></p>
<p>Total Overhead: <?= $total_oh; ?></p>

<h3>Total HPP: <?= $total_hpp; ?></h3>

<form method="POST">
    <button name="simpan">Simpan ke Laporan</button>
</form>