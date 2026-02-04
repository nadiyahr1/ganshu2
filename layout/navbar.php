<nav class="navbar sticky-top">
    <a href="index.php" class="navbar-logo">
        <img src="assets/foto/logo_ganshu.png" alt="">
    </a>

    <div class="navbar-menu">
        <a href="index.php">Beranda</a>
        <a href="#about">Tentang Kami</a>
        <a href="#menu">Menu</a>
        <a href="#promo">Promo</a>
        <a href="#">Galeri</a>
        <a href="#kontak">Kontak</a>
    </div>

    <div class="navbar-icon">
        <!-- IKON SEARCH -->
        <!-- <a href="#"><i class="fas fa-search"></i></a> -->

        <!-- IKON KERANJANG BELANJA -->
        <?php if (empty($_SESSION['keranjang_belanja'])): ?>
            <a href="keranjang.php"><i class="fas fa-shopping-cart"></i></a>
        <?php else: ?>
            <?php
            $items = 0;
            foreach ($_SESSION['keranjang_belanja'] as $id_produk => $jumlah) {
                $items++;
            }
            ?>
            <a href="keranjang.php"><i class="fas fa-shopping-cart"> (<?= $items; ?>)</i></a>
        <?php endif; ?>
        <!-- <a href="#" id="btn-user"><i class="fas fa-user"></i></a> -->

        <!-- IKON PROFIL/LOGIN -->
        <div class="dropdown">
            <a href="#" class="user-icon" id="userDropdown">
                <i class="fas fa-user">
                    <?php if (isset($_SESSION['pelanggan'])): ?>
                        <span class="username"><?= $_SESSION['pelanggan']['nm_pelanggan']; ?></span>
                    <?php endif; ?>
                </i>
            </a>
            <?php if (isset($_SESSION['pelanggan'])): ?>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a href="pelanggan/index.php">Profil</a>
                    <a href="logout.php">Logout</a>
                </div>
            <?php else: ?>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- <div class="user">
        <li><a href="login.php">Login</a></li>
        <li><a href="#">Register</a></li>
    </div>  -->
</nav>