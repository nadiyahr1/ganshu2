<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Edit Kategori</b></h5>
</div>

<?php

$id_kategori = $_GET['id'];
$ambil = $koneksi->query("SELECT * FROM tb_kategori WHERE id_kategori='$id_kategori'");
$edit = $ambil->fetch_assoc();

?>

<form method="POST">
    <div class="card shadow bg-white">
        <div class="card-body">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Nama Kategori</label>
                <div class="col-sm-9">
                    <input type="text" name="nama" class="form-control" value="<?= $edit['nm_kategori']?>" required>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <div class="row">
                <div class="col-md-11">
                    <button name="simpan" class="btn btn-sm btn-success">Simpan</button>
                </div>
                <div class="col-md-1 text-right">
                    <a href="index.php?halaman=kategori" class="btn btn-sm btn-danger">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- PROSES UPDATE KATEGORI -->
<?php

if(isset($_POST['simpan']))
{
    $nama = $_POST['nama'];

    $koneksi->query("UPDATE tb_kategori SET nm_kategori='$nama' WHERE id_kategori='$id_kategori'");

    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo "<script>location='index.php?halaman=kategori';</script>";
}
?>
