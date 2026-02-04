<div class="container-fluid">

    <!-- Page Heading -->
    <div class="shadow p-3 mb-3 bg-white rounded">
        <h5><b>Data Promo</b></h5>
    </div>

    <?php

    include '../config/koneksi.php';

    $promo = array();
    $ambil = $koneksi->query("SELECT * FROM tb_promo ORDER BY id_promo ASC");
    while($pecah = $ambil->fetch_assoc())
    {
        $promo[] = $pecah;
    }

    ?>

    <!-- TOMBOL TAMBAH DATA MENU -->
    <a href="index.php?halaman=tambah_promo" class="btn btn-sm btn-success">
        <i class="fas fa-plus"></i> Tambah Promo
    </a>

    <!-- DataTales Example -->
    <div class="card shadow mb-4 mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Promo</th>
                            <th>Deskripsi</th>
                            <th>Kode Promo</th>
                            <th>Nilai</th>
                            <th>Min. Pembelian</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($promo as $key => $value): ?>
                            <tr>
                                <td width="50"><?= $key + 1; ?></td>
                                <td><?= $value['nama_promo']; ?></td>
                                <td><?= $value['deskripsi_promo']; ?></td>
                                <td><?= $value['kategori_promo'] === 'kode' ? $value['kode_promo'] : 'Tidak Diperlukan'; ?></td>
                                <td>Diskon <?= number_format($value['nilai']); ?>%</td>
                                <td>Rp <?= number_format($value['min_pembelian']); ?></td>
                                <td><?= date('d M Y', strtotime($value['mulai'])); ?> - <?= date('d M Y', strtotime($value['berakhir'])); ?></td>
                                <td><?= ucfirst($value['status_promo']); ?></td>
                                <td class="text-center" width="150">
                                    <a href="index.php?halaman=edit_promo&id=<?= $value['id_promo']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="index.php?halaman=hapus_promo&id=<?= $value['id_promo']; ?>" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Yakin ingin menghapus promo ini?')">Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>