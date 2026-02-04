<div class="container-fluid">

    <!-- Page Heading -->
    <div class="shadow p-3 mb-3 bg-white rounded">
        <h5><b>Halaman Kategori</b></h5>
    </div>

    <?php

    $kategori = array();
    $ambil = $koneksi->query("SELECT * FROM tb_kategori");
    while ($pecah = $ambil->fetch_assoc()) {
        $kategori[] = $pecah;
    }
    ?>

    <!-- TOMBOL TAMBAH KATEGORI -->
    <a href="index.php?halaman=tambah_kategori" class="btn btn-sm btn-success">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>

    <!-- DataTales Example -->
    <div class="card shadow mb-4 mt-3">
        <div class="card-header py-3">

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategori as $key => $value): ?>
                            <tr>
                                <td width="50"><?= $key + 1; ?></td>
                                <td><?= $value['nm_kategori']; ?></td>
                                <td class="text-center" width="150">
                                    <a href="index.php?halaman=edit_kategori&id=<?= $value['id_kategori']; ?>"
                                        class="btn btn-sm btn-primary">Edit
                                    </a>
                                    <a href="index.php?halaman=hapus_kategori&id=<?= $value['id_kategori']; ?>"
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