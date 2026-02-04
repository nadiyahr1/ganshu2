<?php

$id_ulasan = $_GET['id'];


$koneksi->query("DELETE FROM tb_ulasan WHERE id_ulasan='$id_ulasan'");

echo "<script>alert('Data Berhasil Dihapus');</script>";
echo "<script>location='index.php?halaman=penilaian_pelanggan';</script>";

?>