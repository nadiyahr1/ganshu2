<div class="container-fluid">
    <!-- Page Heading -->
    <div class="shadow p-3 mb-3 bg-white rounded">
        <h5><b>Penilaian Pelanggan</b></h5>
    </div>

    <?php
    $ulasan = array();
    $ambil = $koneksi->query("SELECT tb_ulasan.*, tb_pesanan.nomor_pesanan, tb_pelanggan.nm_pelanggan 
    FROM tb_ulasan 
    JOIN tb_pesanan ON tb_ulasan.id_pesanan = tb_pesanan.id_pesanan
    JOIN tb_pelanggan ON tb_pesanan.id_pelanggan = tb_pelanggan.id_pelanggan");

    while ($pecah = $ambil->fetch_assoc()) {
        $ulasan[] = $pecah;
    }
    ?>
    <div class="card shadow mb-4 mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Ulasan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ulasan as $key => $value): ?>
                            <tr>
                                <td width="50"><?= $key + 1; ?></td>
                                <td><?= $value['nomor_pesanan']; ?></td>
                                <td><?= $value['nm_pelanggan']; ?></td>
                                <td width="400"><?= $value['ulasan']; ?></td> 
                                <td>
                                <a href="index.php?halaman=hapus_ulasan&id=<?= $value['id_ulasan']; ?>"
                                        class="btn btn-sm btn-danger">Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>