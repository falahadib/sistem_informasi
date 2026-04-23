<?php
include '../config/koneksi.php';

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM biaya_overhead WHERE id_overhead='$_GET[id]'"));

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE biaya_overhead SET 
        nama_biaya='$_POST[nama]',
        jumlah_biaya='$_POST[jumlah]'
        WHERE id_overhead='$_GET[id]'");

    header("Location: index.php");
}
?>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $data['nama_biaya']; ?>"><br>
    Jumlah: <input type="number" name="jumlah" value="<?= $data['jumlah_biaya']; ?>"><br>
    <button name="update">Update</button>
</form>