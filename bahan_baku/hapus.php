<?php
include '../config/koneksi.php';

mysqli_query($conn, "DELETE FROM bahan_baku WHERE id_bahan='$_GET[id]'");

header("Location: index.php");