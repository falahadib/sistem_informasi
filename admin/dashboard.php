<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../auth/login.php");
}
include '../config/koneksi.php';

// ambil jumlah data
$bahan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bahan_baku"));
$tk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tenaga_kerja"));
$oh = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM biaya_overhead"));
$laporan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM laporan"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h2>Dashboard</h2>
<p>Selamat datang di Sistem HPP</p>

<div class="row">

<div class="col-md-3">
<div class="card text-white bg-primary mb-3">
<div class="card-body">
<h5>Bahan Baku</h5>
<h3><?= $bahan; ?></h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-success mb-3">
<div class="card-body">
<h5>Tenaga Kerja</h5>
<h3><?= $tk; ?></h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-warning mb-3">
<div class="card-body">
<h5>Overhead</h5>
<h3><?= $oh; ?></h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-danger mb-3">
<div class="card-body">
<h5>Laporan</h5>
<h3><?= $laporan; ?></h3>
</div>
</div>
</div>

</div>

<hr>

<div class="d-grid gap-2">
<a href="../bahan_baku/index.php" class="btn btn-primary">Kelola Bahan</a>
<a href="../tenaga_kerja/index.php" class="btn btn-success">Kelola Tenaga Kerja</a>
<a href="../biaya_overhead/index.php" class="btn btn-warning">Kelola Overhead</a>
<a href="../hpp/hitung.php" class="btn btn-info">Hitung HPP</a>
<a href="../laporan/index.php" class="btn btn-dark">Lihat Laporan</a>
</div>

</div>

</body>
</html>