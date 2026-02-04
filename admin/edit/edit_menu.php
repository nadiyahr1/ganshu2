<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Edit Menu</b></h5>
</div>

<?php 

$id_menu = $_GET['id'];

$ambil = $koneksi->query("SELECT * FROM tb_kategori");
while($pecah = $ambil->fetch_array())
{
    $kategori[] = $pecah;
}

$ambil = $koneksi->query("SELECT * FROM tb_menu JOIN tb_kategori 
    ON tb_menu.id_kategori=tb_kategori.id_kategori WHERE id_menu='$id_menu'");
$edit = $ambil->fetch_assoc();

?>

<form method="POST" enctype="multipart/form-data">
    <div class="card shadow bg-white">
        <div class="card-body">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Nama Menu</label>
                <div class="col-sm-9">
                <input type="text" name="nama" class="form-control" value="<?= $edit['nm_menu']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Nama Kategori</label>
                <div class="col-sm-9">
                    <select name="id_kategori" class="form-control" required>
                        <option value="<?= $edit['id_kategori']; ?>">
                            <?= $edit['nm_kategori'];?>
                        </option>
                        <?php foreach ($kategori as $key => $value):?>
                        <option value="<?= $value['id_kategori']; ?>">
                            <?= $value['nm_kategori'];?>
                        </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Foto Menu</label>
                <div class="col-sm-9">
                    <img src="../assets/foto_menu/<?= $edit['foto_menu']; ?>" width="150">
                    <input type="file" name="foto" class="form-control">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Harga</label>
                <div class="col-sm-9">
                <input type="number" name="harga" class="form-control" value="<?= $edit['harga']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Stok</label>
                <div class="col-sm-9">
                <input type="number" name="stok" class="form-control" value="<?= $edit['stok']; ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Status:</label>
                <div class="col-sm-9">
                    <select name="status" class="form-control" required>
                    <option value="Tersedia" <?= $edit['status'] == 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                    <option value="Habis" <?= $edit['status'] == 'Habis' ? 'selected' : ''; ?>>Habis</option>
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
                    <a href="index.php?halaman=data_menu" class="btn btn-sm btn-danger">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- PROSES EDIT MENU -->
<?php

if(isset($_POST['simpan']))
{
    $nama = $_POST['nama'];
    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $status = $_POST['status'];

    $nama_foto = $_FILES['foto']['name'];
    $lokasi_foto = $_FILES['foto']['tmp_name'];

    // JIKA FOTO MENU DIUBAH
    if(!empty($lokasi_foto)){
    move_uploaded_file($lokasi_foto,"../assets/foto_menu/".$nama_foto);
    $koneksi->query("UPDATE tb_menu SET 
    nm_menu = '$nama',
    id_kategori = '$id_kategori',
    foto_menu = '$nama_foto',
    harga = '$harga',
    stok = '$stok',
    status = '$status'
    WHERE id_menu='$id_menu'");
    }else{

    // JIKA FOTO MENU TIDAK DIUBAH
    $koneksi->query("UPDATE tb_menu SET 
    nm_menu = '$nama',
    id_kategori = '$id_kategori',
    harga = '$harga',
    stok = '$stok',
    status = '$status'
    WHERE id_menu='$id_menu'");
    }


    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo "<script>location='index.php?halaman=data_menu';</script>";
}

?>