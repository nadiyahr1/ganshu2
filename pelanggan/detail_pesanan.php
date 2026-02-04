<!-- Page Heading -->
<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Detail Pemesanan</b></h5>
</div>

<?php
$id_pesanan = $_GET['id'];
$subharga = 0;


$ambil = $koneksi->query("SELECT * FROM tb_pesanan JOIN tb_pelanggan
ON tb_pesanan.id_pelanggan=tb_pelanggan.id_pelanggan
WHERE tb_pesanan.id_pesanan='$id_pesanan'");

$detail = $ambil->fetch_assoc();
?>
<!-- <pre><?php print_r($detail); ?></pre> -->


<div class="row">
    <div class="col-md-5">
        <div class="card shadow bg_white">
            

            <div class="card-body justify-content">
                <p>
                    <strong>No. Pesanan: <?= $detail['nomor_pesanan'];?></strong><br><hr>
                    <strong><?= $detail['nm_pelanggan'];?></strong> <br>
                    <?= $detail['alamat_pelanggan'];?><br>
                    *<?= $detail['alamat'];?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow bg_white">
            <div class="card-body">
                <p>
                    Tanggal Pemesanan: <strong><?= date("d F Y", strtotime($detail['tgl_pesan'])); ?> </strong><br>
                    Jenis Pembelian: <strong><?= $detail['jenis_pembelian']; ?></strong><br>
                    Metode Pembayaran: <strong><?= $detail['metode_pembayaran']; ?></strong><br>
                    Tarif Pengiriman: <strong><?= $detail['tarif_pengiriman'];?></strong><br>
                    Total Pesanan: <strong><?= $detail['total_pesanan'];?></strong><br>
                    Total Pembayaran: <strong>Rp <?= number_format($detail['total_pembayaran']);  ?></strong>
                </p>
                    
            </div>
        </div>
    </div>
</div>

<?php
$pm = array();
$ambil = $koneksi->query("SELECT * FROM tb_datapesanan 
WHERE tb_datapesanan.id_pesanan='$id_pesanan'");

while ($pecah = $ambil->fetch_assoc()) {
    $pm[] = $pecah;
}
?>


<div class="card shadow mb-4 mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pm as $key => $value): ?>
                    <?php $subtotal = $value['harga'] * $value['jumlah']; ?>
                    <tr>
                        <td width="50"><?= $key + 1; ?></td>
                        <td><?= $value['nama'] ?></td>
                        <td><?= number_format($value['harga']); ?></td>
                        <td><?= $value['jumlah']; ?></td>
                        <td>Rp<?= number_format($subtotal); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
    </div>
</div>
<!-- Tombol Kembali -->
<a href="index.php?page=pesanan" class="btn btn-outline-success">Kembali</a>