<?php

$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];

$ambil = $koneksi->query("SELECT * FROM tb_pelanggan WHERE id_pelanggan='$id_pelanggan'");
$pecah = $ambil->fetch_assoc();

?>

<div class="shadow p-3 mb-3 rounded">
    <h4>Edit Profil</h4>
</div>

<div class="shadow p-3 mb-3 rounded">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Lengkap:</label>
            <div class="col-sm-9">
                <input type="text" name="nama" class="form-control"
                    value="<?= $pecah['nm_pelanggan']; ?>">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Username</label>
            <div class="col-sm-9">
                <input type="text" name="username" class="form-control"
                    value="<?= $pecah['username_pelanggan']; ?>">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Email:</label>
            <div class="col-sm-9">
                <input type="email" name="email" class="form-control"
                    value="<?= $pecah['email_pelanggan']; ?>">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Password:</label>
            <div class="col-sm-9">
                <input type="password" name="password" class="form-control"
                    value="<?= $pecah['pass_pelanggan']; ?>">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Telepon:</label>
            <div class="col-sm-9">
                <input type="text" name="telp" class="form-control"
                    value="<?= $pecah['tlp_pelanggan']; ?>">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat:</label>
            <div class="col-sm-9">
                <textarea type="text" name="alamat" class="form-control"><?= $pecah['alamat_pelanggan']; ?></textarea>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label"></label>
            <div class="col-sm-9">
                <button name="simpan" class="btn btn-primary">Simpan</button>
            </div>
        </div>

    </form>
</div>

<!-- PROSES UPDATE PROFIL -->
<?php

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $pass = sha1($_POST['password']);
    $telp = $_POST['telp'];
    $alamat = $_POST['alamat'];

    $koneksi->query("UPDATE tb_pelanggan SET
    nm_pelanggan = '$nama',
    username_pelanggan = '$username',
    pass_pelanggan = '$pass',
    tlp_pelanggan = '$telp',
    alamat_pelanggan = '$alamat'
    WHERE id_pelanggan='$id_pelanggan'");

    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo "<script>location='index.php';</script>";
}


?>