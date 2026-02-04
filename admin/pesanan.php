<div class="container-fluid">

    <!-- Page Heading -->
    <div class="shadow p-3 mb-3 bg-white rounded">
        <h5><b>Daftar Pesanan</b></h5>
    </div>

    <?php

    $pesanan = array();
    $ambil = $koneksi->query("SELECT * FROM tb_pesanan JOIN tb_pelanggan
                    ON tb_pesanan.id_pelanggan=tb_pelanggan.id_pelanggan");
    while ($pecah = $ambil->fetch_assoc()) {
        $pesanan[] = $pecah;
    }
    ?>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Pesanan</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pesanan as $key => $value): ?>
                            <tr>
                                <td width="10"><?= $key + 1; ?></td>
                                <td><?= $value['nomor_pesanan']; ?></td>
                                <td><?= $value['nm_pelanggan']; ?></td>
                                <td><?= date("d F Y", strtotime($value['tgl_pesan'])); ?></td>
                                <td><?= $value['jenis_pembelian']; ?></td>
                                <td>
                                    <?php
                                    // Menampilkan status sesuai dengan jenis pembelian
                                    if ($value['jenis_pembelian'] == 'Diantar') {
                                        echo $value['status'];  // Status pengiriman
                                    } else if ($value['jenis_pembelian'] == 'Ambil di Tempat') {
                                        echo $value['status'];  // Status pengambilan
                                    }
                                    ?>
                                </td>
                                <td class="text-center" width="300">
                                    <div class="d-flex flex-row align-items-center justify-content-between">
                                        <a href="index.php?halaman=detail_pesanan&id=<?= $value['id_pesanan'] ?>" class="btn btn-info me-2">Detail Pesanan</a>
                                        <?php if ($value['status'] != 'Selesai'): ?>
                                            <div class="dropdown">
                                                <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    Update Status
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <?php
                                                    // Tampilkan opsi berdasarkan status saat ini
                                                    if ($value['status'] == 'Menunggu Konfirmasi') {
                                                        echo '<li><a class="dropdown-item" href="update_status.php?id=' . $value['id_pesanan'] . '&status=Konfirmasi">Konfirmasi</a></li>';
                                                    } elseif ($value['status'] == 'Konfirmasi') {
                                                        echo '<li><a class="dropdown-item" href="update_status.php?id=' . $value['id_pesanan'] . '&status=Sedang Diproses">Sedang Diproses</a></li>';
                                                    }  elseif ($value['status'] == 'Sedang Diproses') {
                                                        if ($value['jenis_pembelian'] == 'Diantar') {
                                                            echo '<li><a class="dropdown-item" href="update_status.php?id=' . $value['id_pesanan'] . '&status=Sedang Diantar">Sedang Diantar</a></li>';
                                                        } elseif ($value['jenis_pembelian'] == 'Ambil di Tempat') {
                                                            echo '<li><a class="dropdown-item" href="update_status.php?id=' . $value['id_pesanan'] . '&status=Siap Diambil">Siap Diambil</a></li>';
                                                        }
                                                    } elseif ($value['status'] == 'Sedang Diantar' || $value['status'] == 'Siap Diambil') {
                                                        echo '<li><a class="dropdown-item" href="update_status.php?id=' . $value['id_pesanan'] . '&status=Selesai">Selesai</a></li>';
                                                    }
                                                    ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>




                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>