<?php

$id_promo = $_GET['id'];

$ambil = $koneksi->query("SELECT * FROM tb_promo WHERE id_promo='$id_promo'");
$pecah = $ambil->fetch_assoc();

$hapus_foto = $pecah['foto_promo'];

if(file_exists("../assets/foto_promo/".$hapus_foto));
{
    unlink("../assets/foto_promo/".$hapus_foto);
}

$koneksi->query("DELETE FROM tb_promo WHERE id_promo='$id_promo'");

// echo "<pre>";
// print_r($pecah);
// echo "</pre>";

echo "<script>alert('Data Berhasil Dihapus');</script>";
echo "<script>location='index.php?halaman=data_promo';</script>";

?>