<?php
include '../config/koneksi.php';

mysqli_query($conn, "DELETE FROM biaya_overhead WHERE id_overhead='$_GET[id]'");

header("Location: index.php");