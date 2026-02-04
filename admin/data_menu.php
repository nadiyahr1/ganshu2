<div class="container-fluid">

    <!-- Page Heading -->
    <div class="shadow p-3 mb-3 bg-white rounded">
        <h5><b>Data Menu</b></h5>
    </div>

    <?php

    $menu = array();
    $ambil = $koneksi->query("SELECT * FROM tb_menu JOIN tb_kategori 
                    ON tb_menu.id_kategori=tb_kategori.id_kategori");
    while ($pecah = $ambil->fetch_assoc()) {
        $menu[] = $pecah;
    }
    ?>

    <!-- TOMBOL TAMBAH DATA MENU -->
    <a href="index.php?halaman=tambah_menu" class="btn btn-sm btn-success">
        <i class="fas fa-plus"></i> Tambah Menu
    </a>

    <!-- DataTales Example -->
    <div class="card shadow mb-4 mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Foto Menu</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu as $key => $value): ?>
                            <tr>
                                <td width="50"><?= $key + 1; ?></td>
                                <td><?= $value['nm_menu']; ?></td>
                                <td><?= $value['nm_kategori']; ?></td>
                                <td class="text-center">
                                    <img width="150" src="../assets/foto_menu/<?= $value['foto_menu']; ?>">
                                </td>
                                <td>Rp<?= number_format($value['harga']); ?></td>
                                <td><?= number_format($value['stok']); ?></td>
                                <td><?= $value['status']; ?></td>
                                <td class="text-center" width="150">
                                    <a href="index.php?halaman=edit_menu&id=<?= $value['id_menu']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="index.php?halaman=hapus_menu&id=<?= $value['id_menu']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>