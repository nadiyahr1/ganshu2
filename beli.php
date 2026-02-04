<?php

session_start();

$id_menu = $_GET['idmenu'];

if(isset($_SESSION['keranjang_belanja'][$id_menu]))
{
    $_SESSION['keranjang_belanja'][$id_menu]+=1;
}else{
    $_SESSION['keranjang_belanja'][$id_menu]=1;
}

// echo "<pre>";
// print_r($_SESSION['keranjang_belanja']);
// echo "</pre>";

echo "<script>alert('Menu telah masuk ke keranjang');</script>";
echo "<script>location='keranjang.php';</script>";

?>