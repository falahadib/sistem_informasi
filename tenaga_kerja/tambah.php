<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO tenaga_kerja VALUES(
        '$_POST[id]',
        '1',
        '$_POST[nama]',
        '$_POST[jenis]',
        '$_POST[honor]'
    )");

    header("Location: index.php");
}
?>

<h2>Tambah Tenaga Kerja</h2>

<form method="POST">
    ID: <input type="text" name="id"><br>
    Nama: <input type="text" name="nama"><br>
    Jenis: <input type="text" name="jenis"><br>
    Honor: <input type="number" name="honor"><br>
    <button name="simpan">Simpan</button>
</form>