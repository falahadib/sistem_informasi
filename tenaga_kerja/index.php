<?php
include '../config/koneksi.php';
?>

<h2>Data Tenaga Kerja</h2>
<a href="tambah.php">Tambah Data</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Jenis Pekerjaan</th>
    <th>Honor</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM tenaga_kerja");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $d['id_tenaga_kerja']; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['jenis_pekerjaan']; ?></td>
    <td><?= $d['honor']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_tenaga_kerja']; ?>">Edit</a>
        <a href="hapus.php?id=<?= $d['id_tenaga_kerja']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>