<div class="shadow bg-white p-3 mb-3 rounded">
    <h5><strong>Pesanan Saya</strong> </h5>
</div>

<?php
$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];

$pemesanan = array();
$ambil = $koneksi->query("SELECT * FROM tb_pesanan JOIN tb_pelanggan ON
    tb_pesanan.id_pelanggan=tb_pelanggan.id_pelanggan WHERE tb_pesanan.id_pelanggan='$id_pelanggan'");
while ($pecah = $ambil->fetch_assoc()) {
    $pemesanan[] = $pecah;
}
?>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-hover table-striped" id="tables">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pemesanan as $key => $value): ?>
                    <tr>
                        <td><?= $key + 1; ?></td>
                        <td><?= date("d F Y", strtotime($value['tgl_pesan'])); ?></td>
                        <td class="text-center"><?= number_format($value['total_pesanan']); ?></td>
                        <td class="text-center text-danger">
                            <?= $value['status']; ?>
                        </td>
                        <td class="text-center" width="200">
                            <a href="index.php?page=detail_pesanan&id=<?= $value['id_pesanan']; ?>"
                                class="btn btn-info">Detail Pesanan</a>
                            <?php if ($value['status'] == 'Selesai'): ?>
                                <a href="index.php?page=beri_ulasan&id=<?= $value['id_pesanan']; ?>" class="btn btn-success">Nilai</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>