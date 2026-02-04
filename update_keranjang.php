<?php
session_start();

include 'config/koneksi.php';

if (isset($_POST['jumlah'], $_POST['id_menu'])) {
    $id_menu = $_POST['id_menu'];
    $jumlah = $_POST['jumlah'];

    // Validasi jumlah (tidak boleh lebih dari stok)
    $ambil = $koneksi->query("SELECT stok FROM tb_menu WHERE id_menu='$id_menu'");
    if ($ambil->num_rows > 0) {
        $pecah = $ambil->fetch_assoc();
        if ($jumlah > $pecah['stok']) {
            echo "<script>alert('Jumlah melebihi stok yang tersedia!');</script>";
            echo "<script>location='keranjang.php';</script>";
            exit;
        }
    }

    // Update jumlah di keranjang
    $_SESSION['keranjang_belanja'][$id_menu] = $jumlah;

    // Redirect kembali ke keranjang
    echo "<script>location='keranjang.php';</script>";
}
?>
