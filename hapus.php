<?php
include 'config.php';
$id = $_GET['id'];
$koneksi->query("DELETE FROM dosen WHERE id_dosen='$id'");
echo "<script>alert('Data berhasil dihapus!');window.location='index.php';</script>";
?>

