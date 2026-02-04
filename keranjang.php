<?php 
session_start();

include 'config/koneksi.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Ganshu - Kisaran</title>
    <!-- Custom fonts for this template-->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
   
    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <!-- Navbar Start -->
    <?php include 'layout/navbar.php' ?>
    <!-- Navbar End -->

    <section class="page-keranjang">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="#">Keranjang Saya</a></li>
            </ul>

            <div class="card box">
                <div class="card-body">
                    <h2>Keranjang Saya</h2>
                    <?php if(empty($_SESSION['keranjang_belanja'])): ?>
                        <p>Kamu belum memiliki pesanan apapun. <br> 
                        Silahkan pilih menu nya dulu ya, Sayang :).</p>
                    <?php else: ?>
                        <?php 
                        $items = 0;
                        foreach ($_SESSION['keranjang_belanja'] as $id_produk => $jumlah)
                        {
                            $items++;
                        } 
                        ?>
                        <p>Anda memiliki <?= $items ?> items di keranjang belanja</p>
                    <?php endif; ?>
                    
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="table table-hover table-striped" id="tables">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Menu</th>
                                <th>Stok</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $subharga = 0;
                            $total_pesanan = 0;
                            $menu_valid_found = false; // Flag untuk melacak menu valid
                            if (!empty($_SESSION['keranjang_belanja'])):
                                foreach ($_SESSION['keranjang_belanja'] as $id_menu => $jumlah): 
                                    $ambil = $koneksi->query("SELECT * FROM tb_menu WHERE id_menu='$id_menu'");
                                    if ($ambil && $ambil->num_rows > 0): 
                                        $menu_valid_found = true; // Set flag menjadi true jika menu ditemukan
                                        $pecah = $ambil->fetch_assoc();
                                        $subtotal = $pecah['harga'] * $jumlah;
                                        $total_pesanan = $subharga+=$subtotal;
                                        ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><img width="70" src="./assets/foto_menu/<?= $pecah['foto_menu']; ?>"></td>
                                            <td><?= $pecah['nm_menu']; ?></td>
                                            <td><?= $pecah['stok']; ?></td>
                                            <td>
                                                <form method="post" action="update_keranjang.php">
                                                    <input type="number" name="jumlah" value="<?= $jumlah; ?>" min="1" max="<?= $pecah['stok']; ?>" style="width: 60px;">
                                                    <input type="hidden" name="id_menu" value="<?= $pecah['id_menu']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                                </form>
                                            </td>
                                            <td>Rp <?= number_format($pecah['harga']); ?></td>
                                            <td>Rp <?= number_format($subtotal); ?></td>
                                            <td>
                                                <a href="hapus_keranjang.php?idmenu=<?= $pecah['id_menu']; ?>" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <?php if (!$menu_valid_found): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada menu valid dalam keranjang.</td>
                                    </tr>
                                <?php endif; ?>
                            <?php else: ?>
                                <tr><td colspan='8' class='text-center'>Keranjang belanja kosong.</td></tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6">Total Pesanan</th>
                                <th>Rp <?= number_format($total_pesanan);?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-10">
                            <a href="index.php#menu" class="btn btn-outline-success btn-sm">Kembali Belanja</a>
                        </div>
                        <div class="col-md-2 text-right">
                        <a href="checkout.php" class="btn btn-outline-warning btn-sm">Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>
    <script src="assets/js/main.js"></script>

    <!-- Page level plugins -->
    <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="assets/js/demo/datatables-demo.js"></script>
</body>
</html>