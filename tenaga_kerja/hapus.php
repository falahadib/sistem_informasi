<?php
include '../config/koneksi.php';

mysqli_query($conn, "DELETE FROM tenaga_kerja WHERE id_tenaga_kerja='$_GET[id]'");

header("Location: index.php");