<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Tambah Menu</b></h5>
</div>

<?php 

$kategori = array();
$ambil = $koneksi->query("SELECT * FROM tb_kategori");
while($pecah = $ambil->fetch_assoc())
{
    $kategori[] = $pecah;
}

?>

<form method="POST" enctype="multipart/form-data">
    <div class="card shadow bg-white">
        <div class="card-body">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Nama Menu</label>
                <div class="col-sm-9">
                <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Menu" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Nama Kategori</label>
                <div class="col-sm-9">
                    <select name="id_kategori" class="form-control" required>
                        <option selected disabled>-Pilih Kategori Menu-</option>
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
                <input type="file" name="foto" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Harga</label>
                <div class="col-sm-9">
                <input type="number" name="harga" class="form-control" placeholder="Masukkan Harga Menu" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Stok</label>
                <div class="col-sm-9">
                <input type="number" name="stok" class="form-control" placeholder="Masukkan Jumlah Stok" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Status:</label>
                <div class="col-sm-9">
                    <select name="status" class="form-control" required>
                        <option selected disabled>-Pilih Status Menu-</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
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

<!-- PROSES SIMPAN DATA -->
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

    move_uploaded_file($lokasi_foto,"../assets/foto_menu/".$nama_foto);
    $koneksi->query("INSERT INTO tb_menu (nm_menu,id_kategori,foto_menu,harga,stok,status)
    VALUES ('$nama','$id_kategori','$nama_foto','$harga','$stok','$status')");

    echo "<script>alert('Data Berhasil Disimpan');</script>";
    echo "<script>location='index.php?halaman=data_menu';</script>";
}

?>