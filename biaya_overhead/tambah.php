<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO biaya_overhead VALUES(
        '$_POST[id]',
        '1',
        '$_POST[nama]',
        '$_POST[jumlah]'
    )");

    header("Location: index.php");
}
?>

<form method="POST">
    ID: <input type="text" name="id"><br>
    Nama Biaya: <input type="text" name="nama"><br>
    Jumlah: <input type="number" name="jumlah"><br>
    <button name="simpan">Simpan</button>
</form>