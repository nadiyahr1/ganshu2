<?php 

session_start();

$id_menu = $_GET['idmenu'];

unset($_SESSION['keranjang_belanja'][$id_menu]);

echo "<script>alert('Menu berhasil terhapus');</script>";
echo "<script>location='keranjang.php';</script>";

?>