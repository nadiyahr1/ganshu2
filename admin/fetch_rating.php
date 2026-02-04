<?php
require '../config/koneksi.php';

$id_pesanan = $_POST['id_pesanan'];

$ambil = $koneksi->query("
    SELECT tb_menu.nama_menu, tb_rating_menu.rating 
    FROM tb_rating_menu 
    JOIN tb_menu ON tb_rating_menu.id_menu = tb_menu.id_menu 
    WHERE tb_rating_menu.id_pesanan = '$id_pesanan'
");

while ($pecah = $ambil->fetch_assoc()) {
    echo "<tr><td>{$pecah['nama_menu']}</td><td>{$pecah['rating']}</td></tr>";
}
?>
