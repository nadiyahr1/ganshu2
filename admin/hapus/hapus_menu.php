<?php

$id_menu = $_GET['id'];

$ambil = $koneksi->query("SELECT * FROM tb_menu WHERE id_menu='$id_menu'");
$pecah = $ambil->fetch_assoc();

$hapus_foto = $pecah['foto_menu'];

if(file_exists("../assets/foto_menu/".$hapus_foto));
{
    unlink("../assets/foto_menu/".$hapus_foto);
}

$koneksi->query("DELETE FROM tb_menu WHERE id_menu='$id_menu'");

// echo "<pre>";
// print_r($pecah);
// echo "</pre>";

echo "<script>alert('Data Berhasil Dihapus');</script>";
echo "<script>location='index.php?halaman=data_menu';</script>";

?>