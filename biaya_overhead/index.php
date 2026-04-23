<?php
include '../config/koneksi.php';
?>

<h2>Biaya Overhead</h2>
<a href="tambah.php">Tambah Data</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nama Biaya</th>
    <th>Jumlah</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM biaya_overhead");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $d['id_overhead']; ?></td>
    <td><?= $d['nama_biaya']; ?></td>
    <td><?= $d['jumlah_biaya']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_overhead']; ?>">Edit</a>
        <a href="hapus.php?id=<?= $d['id_overhead']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>