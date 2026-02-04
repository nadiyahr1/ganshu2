<?php

$id_pesanan = $_GET['id'];
$subharga = 0;


$ambil = $koneksi->query("SELECT * FROM tb_pesanan JOIN tb_pelanggan
ON tb_pesanan.id_pelanggan=tb_pelanggan.id_pelanggan
WHERE tb_pesanan.id_pesanan='$id_pesanan'");

$detail = $ambil->fetch_assoc();
?>


<!-- Page Heading -->
<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Detail Pemesanan</b> - <span>Nomor Pesanan <strong><?= $detail['nomor_pesanan'] ?></strong> </span></h5>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow bg_white">
            <div class="card-header">
                <strong>Data Pelanggan</strong>
            </div>

            <div class="card-body row">
                <label class="col-md-5 col-form-label">Nama: </label>
                <label class="col-md-7 col-form-label"><?= $detail['nm_pelanggan'] ?></label>

                <label class="col-md-5 col-form-label">Email: </label>
                <label class="col-md-7 col-form-label"><?= $detail['email_pelanggan'] ?></label>

                <label class="col-md-5 col-form-label">Telepon: </label>
                <label class="col-md-7 col-form-label"><?= $detail['tlp_pelanggan'] ?></label>

                <label class="col-md-5 col-form-label">Alamat: </label>
                <label class="col-md-7 col-form-label"><?= $detail['alamat_pelanggan'] ?></label>

                <label class="col-md-5 col-form-label">Alamat Lain: </label>
                <label class="col-md-7 col-form-label"><?= $detail['alamat'] ?></label>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow bg_white">
            <div class="card-header">
                <strong>Data Pesanan</strong>
            </div>
            <div class="card-body row">
                <label class="col-md-6 col-form-label">Tanggal: </label>
                <label class="col-md-6 col-form-label">
                    <?= date("d F Y", strtotime($detail['tgl_pesan'])); ?>
                </label>

                <label class="col-md-6 col-form-label">Metode Pembayaran: </label>
                <label class="col-md-6 col-form-label">
                    <?= $detail['metode_pembayaran'];  ?>
                </label>

                <label class="col-md-6 col-form-label">Total Pesanan: </label>
                <label class="col-md-6 col-form-label">
                    Rp <?= number_format($detail['total_pesanan']);  ?>
                </label>

                <label class="col-md-6 col-form-label">Tarif Pengiriman: </label>
                <label class="col-md-6 col-form-label">
                    Rp <?= number_format($detail['tarif_pengiriman']);  ?>
                </label>

                <label class="col-md-6 col-form-label">Total Pembayaran: </label>
                <label class="col-md-6 col-form-label">
                    Rp <?= number_format($detail['total_pembayaran']);  ?>
                </label>

                <label class="col-md-6 col-form-label">Status: </label>
                <label class="col-md-6 col-form-label text-danger">
                    <?php
                        // Menampilkan status sesuai dengan jenis pembelian
                        if ($detail['jenis_pembelian'] == 'Diantar') {
                            echo $detail['status'];  // Status pengiriman
                        } else if ($detail['jenis_pembelian'] == 'Ambil di Tempat') {
                            echo $detail['status'];  // Status pengambilan
                        }
                    ?>
                </label>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body row">
                <!-- Tambahan untuk bukti transfer -->
                <?php if ($detail['metode_pembayaran'] == 'DANA' && !empty($detail['bukti_transfer'])): ?>
                    <label class="col-md-12"><strong>Bukti Transfer:</strong></label>
                    <div class="col-md-12">
                        <img src="../assets/bukti_transfer/<?= $detail['bukti_transfer']; ?>"
                            alt="Bukti Transfer"
                            class="img-fluid shadow-sm rounded"
                            style="max-width: 80%; height: 80%;">
                    </div>
                <?php elseif ($detail['metode_pembayaran'] == 'DANA' && empty($detail['bukti_transfer'])): ?>
                    <div class="col-md-12 mt-3">
                        <span class="text-danger">Bukti transfer tidak ditemukan.</span>
                    </div>
                <?php endif; ?>

                <!-- Tombol Konfirmasi Pembayaran -->
                <?php if ($detail['metode_pembayaran'] == 'DANA' && $detail['status'] == 'Menunggu Konfirmasi'): ?>
                    <div class="col-md-12 mt-3 text-center">
                        <a href="update_status.php?id=<?= $detail['id_pesanan']; ?>&status=Konfirmasi"
                            class="btn btn-success">Konfirmasi Pembayaran</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>



<?php
$pm = array();
$ambil = $koneksi->query("SELECT * FROM tb_datapesanan JOIN tb_menu 
ON tb_datapesanan.id_menu=tb_menu.id_menu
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
                        <th>Nama</th>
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
                        <td><?= $value['nm_menu'] ?></td>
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
<a href="index.php?halaman=pesanan" class="btn btn-success">Kembali</a>