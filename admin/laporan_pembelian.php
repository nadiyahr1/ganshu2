<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Halaman Laporan Transaksi</b></h5>
</div>

<?php
$semuadata = []; // Inisialisasi variabel
$tgl_mulai = "";
$tgl_selesai = "";
$status = "";

if (isset($_POST['cari'])) {
    $tgl_mulai = $_POST['tglm'];
    $tgl_selesai = $_POST['tgls'];
    $status = $_POST['status'];

    // Query untuk mendapatkan data
    $ambil = $koneksi->query("SELECT * FROM tb_pesanan 
        WHERE status='$status' AND tgl_pesan BETWEEN '$tgl_mulai' AND '$tgl_selesai'");

    while ($pecah = $ambil->fetch_assoc()) {
        $semuadata[] = $pecah;
    }
}
?>

<div class="card shadow bg-white">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Mulai:</label>
                        <div class="col-sm-9">
                            <input type="date" name="tglm" class="form-control" value="<?php echo $tgl_mulai; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Selesai:</label>
                        <div class="col-sm-9">
                            <input type="date" name="tgls" class="form-control" value="<?php echo $tgl_selesai; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <select name="status" class="form-control" required>
                                <option selected disabled>Pilih Status</option>
                                <option value="menunggu konfirmasi" <?= ($status === 'menunggu konfirmasi') ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                                <option value="diproses" <?= ($status === 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                                <option value="siap diambil" <?= ($status === 'siap diambil') ? 'selected' : ''; ?>>Siap Diambil</option>
                                <option value="sedang dikirim" <?= ($status === 'sedang dikirim') ? 'selected' : ''; ?>>Sedang Dikirim</option>
                                <option value="selesai" <?= ($status === 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-1">
                    <button name="cari" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tampilkan hasil laporan -->
<?php if (!empty($semuadata)): ?>
<div class="card mt-3 shadow bg-white">
    <div class="card-body">
        <h5><b>Hasil Laporan</b></h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pelanggan</th>
                    <th>No Pesanan</th>
                    <th>Tanggal Pesan</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($semuadata as $key => $value): ?>
                <tr>
                    <td><?= $key + 1; ?></td>
                    <td><?= $value['id_pelanggan']; ?></td>
                    <td><?= $value['nomor_pesanan']; ?></td>
                    <td><?= date("d F Y", strtotime($value['tgl_pesan'])); ?></td>
                    <td><?= ucfirst($value['status']); ?></td>
                    <td>Rp. <?= number_format($value['total_pesanan'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="cetak_laporan.php?tglm=<?= $tgl_mulai; ?>&tgls=<?= $tgl_selesai; ?>&status=<?= $status; ?>" class="btn btn-success" target="_blank">
            <i class="fas fa-print"></i> Cetak Laporan
        </a>
    </div>
</div>
<!-- <div class="card shadow bg-white">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-stripped" id="tables">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semuadata as $key => $value): ?>
                    <tr>
                        <td width="50"><?= $key+1;?></td>
                        <td><?= $value['nm_pelanggan'];?></td>
                        <td><?= $value['tgl_pesan'];?></td>
                        <td><?= $value['status'];?></td>
                        <td>Rp <?= number_format($value['status']);?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div> -->
<?php endif; ?>
