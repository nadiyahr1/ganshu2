<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Edit Menu</b></h5>
</div>

<?php

$id_promo = $_GET['id'];

$ambil = $koneksi->query("SELECT * FROM tb_promo WHERE id_promo='$id_promo'");
$edit = $ambil->fetch_assoc();

?>

<form method="POST" enctype="multipart/form-data">
    <div class="card shadow bg-white">
        <div class="card-body">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Nama Promo</label>
                <div class="col-sm-9">
                    <input type="text" name="nama_promo" class="form-control" value="<?= $edit['nama_promo']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Foto Promo</label>
                <div class="col-sm-9">
                    <img src="../assets/foto_promo/<?= $edit['foto_promo']; ?>" width="150">
                    <input type="file" name="foto" class="form-control">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Deskripsi Promo</label>
                <div class="col-sm-9">
                    <textarea name="deskripsi" class="form-control"
                        value="<?= $edit['deskripsi_promo']; ?>" required>
                    </textarea>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Kategori Promo</label>
                <div class="col-sm-9">
                    <select class="form-select" name="kategori" required onchange="toggleKodePromo()">
                        <option selected disabled>-Pilih Kategori Promo</option>
                        <option value="kode" <?= $edit['kategori_promo'] == 'kode' ? 'selected' : ''; ?>>Menggunakan Kode</option>
                        <option value="otomatis" <?= $edit['kategori_promo'] == 'otomatis' ? 'selected' : ''; ?>>Otomatis</option>
                    </select>
                </div>
            </div>

            <div class="form-group row" id="kodePromoGroup">
                <label class="col-sm-3 col-form-label">Kode Promo</label>
                <div class="col-sm-9">
                    <input type="text" name="kode_promo" class="form-control" value="<?= $edit['kode_promo']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Nilai Promo</label>
                <div class="col-sm-9">
                    <input type="number" name="nilai" class="form-control" value="<?= $edit['nilai']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Minimal Pembelian</label>
                <div class="col-sm-9">
                    <input type="number" name="min_pembelian" class="form-control" value="<?= $edit['min_pembelian']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Mulai</label>
                <div class="col-sm-9">
                    <input type="date" name="mulai" class="form-control" value="<?= $edit['mulai']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Berakhir</label>
                <div class="col-sm-9">
                    <input type="date" name="berakhir" class="form-control" value="<?= $edit['berakhir']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Status:</label>
                <div class="col-sm-9">
                    <select name="status" class="form-control" required>
                        <option value="aktif" <?= $edit['status_promo'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?= $edit['status_promo'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <div class="row">
                <div class="col-md-11">
                    <button name="simpan" class="btn btn-sm btn-success">Simpan</button>
                </div>
                <div class="col-md-1 text-right">
                    <a href="index.php?halaman=data_promo" class="btn btn-sm btn-danger">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- PROSES EDIT MENU -->
<?php

if (isset($_POST['simpan'])) {
    $nama_promo = $_POST['nama_promo'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori']; // kode atau otomatis
    $kode_promo = $kategori == 'kode' ? $_POST['kode_promo'] : null; // Hanya diisi jika kategori kode
    $nilai = $_POST['nilai'];
    $min_pembelian = $_POST['min_pembelian'];
    $mulai = $_POST['mulai'];
    $berakhir = $_POST['berakhir'];
    $status = $_POST['status'];

    $nama_foto = $_FILES['foto']['name'];
    $lokasi_foto = $_FILES['foto']['tmp_name'];

    // JIKA FOTO MENU DIUBAH
    if (!empty($lokasi_foto)) {
        move_uploaded_file($lokasi_foto, "../assets/foto_promo/" . $nama_foto);
        $koneksi->query("UPDATE tb_promo SET 
    nama_promo = '$nama_promo',
    foto_promo = '$nama_foto',
    deskripsi_promo = '$deskripsi',
    kategori_promo = '$kategori',
    kode_promo = '$kode_promo',
    nilai = '$nilai',
    min_pembelian = '$min_pembelian',
    mulai = '$mulai',
    berakhir = '$berakhir',
    status_promo = '$status'
    WHERE id_promo='$id_promo'");
    } else {

        // JIKA FOTO MENU TIDAK DIUBAH
        $koneksi->query("UPDATE tb_promo SET 
    nama_promo = '$nama_promo',
    deskripsi_promo = '$deskripsi',
    kategori_promo = '$kategori',
    kode_promo = '$kode_promo',
    nilai = '$nilai',
    min_pembelian = '$min_pembelian',
    mulai = '$mulai',
    berakhir = '$berakhir',
    status_promo = '$status'
    WHERE id_promo='$id_promo'");
    }


    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo "<script>location='index.php?halaman=data_promo';</script>";
}

?>