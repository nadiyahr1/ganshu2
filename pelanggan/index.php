<?php 
session_start();

include '../config/koneksi.php';

if (!isset($_SESSION['pelanggan']['id_pelanggan'])) {
    echo "<script>alert('SILAHKAN LOGIN!');</script>";
    echo "<script>location='../login.php';</script>";
    exit();
}

$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];

$ambil = $koneksi->query("SELECT * FROM tb_pelanggan
    WHERE id_pelanggan='$id_pelanggan'");
$pecah = $ambil->fetch_assoc();




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Ganshu - Kisaran</title>
    <!-- Custom fonts for this template-->
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
   
    <!-- Custom styles for this template-->
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="../assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
    <!-- Navbar Start -->
    <nav class="navbar sticky-top">
    <a href="index.php" class="navbar-logo">
        <img src="../assets/foto/logo_ganshu.png" alt="">
    </a>

    <div class="navbar-menu">
        <a href="../index.php">Beranda</a>
        <a href="#about">Tentang Kami</a>
        <a href="../index.php">Menu</a>
        <a href="#">Promo</a>
        <a href="#">Galeri</a>
        <a href="#kontak">Kontak</a>
    </div>

    <div class="navbar-icon">
        <!-- <a href="#"><i class="fas fa-search"></i></a> -->
        <?php if (empty($_SESSION['keranjang_belanja'])): ?>
            <a href="../keranjang.php"><i class="fas fa-shopping-cart"></i></a>
        <?php else: ?>
            <?php
            $items = 0;
            foreach ($_SESSION['keranjang_belanja'] as $id_produk => $jumlah) {
                $items++;
            }
            ?>
            <a href="../keranjang.php"><i class="fas fa-shopping-cart"> (<?= $items; ?>)</i></a>
        <?php endif; ?>
        <!-- <a href="#" id="btn-user"><i class="fas fa-user"></i></a> -->
        <div class="dropdown">
            <a href="#" class="user-icon" id="userDropdown">
                <i class="fas fa-user">
                    <?php if (isset($_SESSION['pelanggan'])): ?>
                        <span class="username"><?= $_SESSION['pelanggan']['nm_pelanggan']; ?></span>
                    <?php endif; ?>
                </i>
            </a>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a href="index.php">Profil</a>
                    <a href="../logout.php">Logout</a>
                </div>
        </div>
    </div>
</nav> 
    <!-- Navbar End -->

    <section class="page-profil mt-5">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="../index.php">Beranda</a></li>
                <li><a href="#">Profil</a></li>
            </ul>

            <div class="row">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                <h2><?= $pecah['nm_pelanggan']; ?></h2>
                                <p><?= $pecah['tlp_pelanggan'];?></p>
                            </div>
                            <hr>
                            <div class="card-body">
                                <ul class="nav nav-pills flex-column">
                                    <li class="nav-item">
                                        <a href="../index.php" class="nav-link">Beranda</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="index.php?page=pesanan" class="nav-link">Pesanan Saya</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="index.php?page=edit_profil" class="nav-link">Edit Profil</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-body">
                            <?php if(isset($_GET['page']))
                            {
                                if($_GET['page']=="pesanan")
                                {
                                    include 'pesanan.php';
                                }
                                if($_GET['page']=="detail_pesanan")
                                {
                                    include 'detail_pesanan.php';
                                }
                                if($_GET['page']=="edit_profil")
                                {
                                    include 'edit_profil.php';
                                }
                                if($_GET['page']=="beri_ulasan")
                                {
                                    include 'beri_ulasan.php';
                                }
                            }
                            else
                            {
                                include 'home.php';
                            }

                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            
        </div>
    </section>

    


    <!-- Bootstrap core JavaScript-->
    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../assets/js/sb-admin-2.min.js"></script>
    <script src="../assets/js/main.js"></script>

    <!-- Page level plugins -->
    <script src="../assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../assets/js/demo/datatables-demo.js"></script>
</body>
</html>