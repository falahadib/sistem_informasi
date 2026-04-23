<?php
include '../config/koneksi.php';

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bahan_baku WHERE id_bahan='$_GET[id]'"));

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE bahan_baku SET 
        nama_bahan='$_POST[nama]',
        jumlah='$_POST[jumlah]',
        harga='$_POST[harga]'
        WHERE id_bahan='$_GET[id]'");

    header("Location: index.php");
}
?>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $data['nama_bahan']; ?>"><br>
    Jumlah: <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>"><br>
    Harga: <input type="number" name="harga" value="<?= $data['harga']; ?>"><br>
    <button name="update">Update</button>
</form>