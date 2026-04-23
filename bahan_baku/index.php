<?php
include '../config/koneksi.php';
?>

<h2>Data Bahan Baku</h2>
<a href="tambah.php">Tambah Data</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Jumlah</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM bahan_baku");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $d['id_bahan']; ?></td>
    <td><?= $d['nama_bahan']; ?></td>
    <td><?= $d['jumlah']; ?></td>
    <td><?= $d['harga']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_bahan']; ?>">Edit</a>
        <a href="hapus.php?id=<?= $d['id_bahan']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>