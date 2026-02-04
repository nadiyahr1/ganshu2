<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembelian</title>
</head>
<body onload="window.print()">
    <h3>Laporan Pembelian</h3>
    <hr>

    <?php
    include('../config/koneksi.php');

    // Ambil parameter dari URL
    $tgl_mulai = $_GET['tglm'];
    $tgl_selesai = $_GET['tgls'];
    $status = $_GET['status'];

    // Query untuk mendapatkan data sesuai parameter
    $sql = mysqli_query($koneksi, "SELECT * FROM tb_pesanan WHERE status='$status' AND tgl_pesan BETWEEN '$tgl_mulai' AND '$tgl_selesai'");

    // Variabel untuk menghitung total
    $total_keseluruhan = 0;

    if ($sql && mysqli_num_rows($sql) > 0): ?>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pemesanan</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($data = mysqli_fetch_array($sql)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= date("d F Y", strtotime($data['tgl_pesan'])); ?></td>
                            <td><?= ucfirst($data['status']); ?></td>
                            <td>Rp. <?= number_format($data['total_pesanan'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php 
                        // Menambahkan nilai total pesanan ke total keseluruhan
                        $total_keseluruhan += $data['total_pesanan']; 
                        ?>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Menampilkan total keseluruhan -->
        <div class="total">
            <h4><b>Total Keseluruhan: </b>Rp. <?php echo number_format($total_keseluruhan, 0, ',', '.'); ?></h4>
        </div>

    <?php else: ?>
        <p>Tidak ada data yang ditemukan untuk laporan ini.</p>
    <?php endif; ?>
</body>
</html>
