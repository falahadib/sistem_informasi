<?php
include '../config/koneksi.php';

$data = mysqli_query($conn, "
    SELECT laporan.*, hpp.total_hpp 
    FROM laporan 
    JOIN hpp ON laporan.id_hpp = hpp.id_hpp
");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

<h2>Laporan HPP</h2>

<a href="cetak.php" target="_blank" class="btn btn-primary mb-3">Cetak</a>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Tanggal</th>
    <th>Total HPP</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['id_laporan']; ?></td>
    <td><?= $d['tanggal']; ?></td>
    <td>Rp <?= number_format($d['total_hpp'],0,',','.'); ?></td>
</tr>
<?php } ?>

</table>

</div>