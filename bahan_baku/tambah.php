<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO bahan_baku VALUES(
        '$_POST[id]',
        '1',
        '$_POST[nama]',
        '$_POST[jumlah]',
        '$_POST[harga]'
    )");

    header("Location: index.php");
}
?>

<h2>Tambah Bahan Baku</h2>

<form method="POST">
    ID: <input type="text" name="id"><br>
    Nama: <input type="text" name="nama"><br>
    Jumlah: <input type="number" name="jumlah"><br>
    Harga: <input type="number" name="harga"><br>
    <button name="simpan">Simpan</button>
</form>