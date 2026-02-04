<?php
include '../config/koneksi.php'; // Koneksi ke database

if (isset($_GET['id'])) {
    $id_promo = $_GET['id'];
    $query = "SELECT * FROM tb_promo WHERE id_promo = $id_promo";
    $result = $koneksi->query($query);

    if ($result->num_rows > 0) {
        $promo = $result->fetch_assoc();
    } else {
        echo "Promo tidak ditemukan.";
        exit;
    }
} else {
    echo "ID promo tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $promo['nama_promo']; ?></title>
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

    <section class="page-promo">
        <div class="container">
            <div class="shadow p-3 mb-3 rounded">
                <h1><?php echo $promo['nama_promo']; ?></h1>
            </div>
            <img class="promo-image" src="../assets/foto_promo/<?php echo $promo['foto_promo']; ?>" alt="<?php echo $promo['nama_promo']; ?>">
            <p><?php echo $promo['deskripsi_promo']; ?></p>
            <?php if ($promo['kategori_promo'] === 'kode') { ?>
                <p>Tata Cara Penggunaan Kode Promo:</p>
                    <ol>
                        <li>Salin kode promo dengan mengklik tombol "Salin Kode".</li>
                        <li>Masukkan kode promo saat checkout pada kolom "Kode Promo".</li>
                        <li>Diskon akan diterapkan pada total pembayaran Anda.</li>
                    </ol>
                <p>Kode Promo: <strong><?php echo $promo['kode_promo']; ?></strong></p>
                <button onclick="salinKode('<?php echo $promo['kode_promo']; ?>')">Salin Kode</button>
            <?php } else { ?>
                <p>Promo ini otomatis berlaku saat checkout.</p>
            <?php } ?>
            <div class="text-center mt-4">
                <a href="../index.php#promo" class="btn btn-primary">Kembali ke Halaman Utama</a>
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

    <!-- Salin Kode -->
    <script>
        function salinKode(kode) {
            navigator.clipboard.writeText(kode).then(() => {
                alert('Kode promo berhasil disalin!');
            }).catch(err => {
                alert('Gagal menyalin kode promo.');
                console.error('Error:', err);
            });
        }
    </script>

</body>

</html>