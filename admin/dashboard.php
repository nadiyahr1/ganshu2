<?php


$jumlahPelanggan = $koneksi->query("SELECT COUNT(*) as total FROM tb_pelanggan")->fetch_assoc()['total'];
$jumlahPendapatan = $koneksi->query("SELECT SUM(total_pembayaran) as total FROM tb_pesanan")->fetch_assoc()['total'];
$jumlahPesanan = $koneksi->query("SELECT COUNT(*) as total FROM tb_pesanan")->fetch_assoc()['total'];

$menuFavorit = $koneksi->query("SELECT tb_menu.nm_menu, AVG(tb_rating_menu.rating) as avg_rating
    FROM tb_rating_menu 
    JOIN tb_menu ON tb_rating_menu.id_menu = tb_menu.id_menu 
    GROUP BY tb_rating_menu.id_menu 
    ORDER BY avg_rating DESC");


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
</head>

<body>
    <div class="shadow p-3 mb-3 bg-white rounded">
        <h5>Selamat Datang <strong><?= $_SESSION['admin']['nama_lengkap']; ?></strong>
            Anda telah login sebagai Admin</h5>
    </div>
    <div class="container my-4">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        Jumlah Pelanggan
                        <div class="h5 mb-0 font-weight-bold">
                            <p><?= $jumlahPelanggan; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        Jumlah Pendapatan
                        <div class="h5 mb-0 font-weight-bold">
                            <p>Rp. <?= number_format($jumlahPendapatan, 0, ',', '.'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card bg-warning text-white shadow">
                    <div class="card-body">
                        Jumlah Pesanan
                        <div class="h5 mb-0 font-weight-bold">
                            <p><?= $jumlahPesanan ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Menu Favorit Berdasarkan Rating</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th>Rata-rata Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($menu = $menuFavorit->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $menu['nm_menu']; ?></td>
                                    <td><?= number_format($menu['avg_rating'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</body>

</html>