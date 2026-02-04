<div class="container-fluid">

    <!-- Page Heading -->
    <div class="shadow p-3 mb-3 bg-white rounded">
        <h5><b>Data Pelanggan</b></h5>
    </div>

    <?php

    $pelanggan = array();
    $ambil = $koneksi->query("SELECT * FROM tb_pelanggan");
    while ($pecah = $ambil->fetch_assoc()) {
        $pelanggan[] = $pecah;
    }
    ?>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>No Telp</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pelanggan as $key => $value): ?>
                            <tr>
                                <td width="50"><?= $key + 1; ?></td>
                                <td><?= $value['nm_pelanggan']; ?></td>
                                <td><?= $value['email_pelanggan']; ?></td>
                                <td><?= $value['username_pelanggan']; ?></td>
                                <td><?= $value['tlp_pelanggan']; ?></td>
                                <td class="text-center" width="150">
                                    <a href="3" class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>