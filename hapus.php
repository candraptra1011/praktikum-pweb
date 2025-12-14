<?php
include 'koneksi.php';

$nisn = $_GET['nisn'];

mysqli_query($koneksi, "DELETE FROM regis_siswa WHERE nisn='$nisn'");

header("Location: index.php");
?>
