<?php
include '../config/koneksi.php';

$id_pesanan = isset($_GET['id']) ? intval($_GET['id']) : 0;
$status_baru = isset($_GET['status']) ? $koneksi->real_escape_string($_GET['status']) : '';

if ($id_pesanan <= 0 || empty($status_baru)) {
    header('Location: index.php?halaman=pesanan&error=invalid_input');
    exit;
}

// Ambil data pesanan
$ambil = $koneksi->query("SELECT * FROM tb_pesanan WHERE id_pesanan='$id_pesanan'");
if ($ambil->num_rows === 0) {
    header('Location: index.php?halaman=pesanan&error=not_found');
    exit;
}
$pesanan = $ambil->fetch_assoc();
$status_sekarang = $pesanan['status'];

// Validasi perubahan status
$valid_status = false;
$status_diantar = ['Menunggu Konfirmasi', 'Konfirmasi', 'Sedang Diproses', 'Sedang Diantar', 'Selesai'];
$status_ambil = ['Menunggu Konfirmasi', 'Konfirmasi', 'Sedang Diproses', 'Siap Diambil', 'Selesai'];

if (in_array($status_baru, $status_diantar) || in_array($status_baru, $status_ambil)) {
    $valid_status = true;
}

// Update status jika valid
if ($valid_status) {
    $update = $koneksi->query("UPDATE tb_pesanan SET status='$status_baru' WHERE id_pesanan='$id_pesanan'");
    if ($update) {
        header('Location: index.php?halaman=pesanan&success=update_success');
    } else {
        header('Location: index.php?halaman=pesanan&error=update_failed');
    }
} else {
    header('Location: index.php?halaman=pesanan&error=invalid_status');
}
exit;
