<?php
include '../config/koneksi.php';

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tenaga_kerja WHERE id_tenaga_kerja='$_GET[id]'"));

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE tenaga_kerja SET 
        nama='$_POST[nama]',
        jenis_pekerjaan='$_POST[jenis]',
        honor='$_POST[honor]'
        WHERE id_tenaga_kerja='$_GET[id]'");

    header("Location: index.php");
}
?>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $data['nama']; ?>"><br>
    Jenis: <input type="text" name="jenis" value="<?= $data['jenis_pekerjaan']; ?>"><br>
    Honor: <input type="number" name="honor" value="<?= $data['honor']; ?>"><br>
    <button name="update">Update</button>
</form>