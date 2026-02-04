<?php 

$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];

$ambil = $koneksi->query("SELECT * FROM tb_pelanggan WHERE id_pelanggan='$id_pelanggan'");
$pecah = $ambil->fetch_assoc();

?>

<div class="shadow p-3 mb-3 rounded">
    <h4>Selamat Datang <strong><?= $_SESSION['pelanggan']['nm_pelanggan'];?></strong></h4>
</div>

<div class="shadow p-3 mb-3 rounded">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Lengkap:</label>
            <div class="col-sm-9">
                <input type="text" name="judul" class="form-control" 
                value="<?= $pecah['nm_pelanggan'];?>" readonly>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Username:</label>
            <div class="col-sm-9">
                <input type="text" name="judul" class="form-control" 
                value="<?= $pecah['username_pelanggan'];?>" readonly>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Email:</label>
            <div class="col-sm-9">
                <input type="email" name="judul" class="form-control" 
                value="<?= $pecah['email_pelanggan'];?>" readonly>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Telepon:</label>
            <div class="col-sm-9">
                <input type="text" name="judul" class="form-control" 
                value="<?= $pecah['tlp_pelanggan'];?>" readonly>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat:</label>
            <div class="col-sm-9">
                <textarea type="text" name="judul" class="form-control" 
                readonly><?= $pecah['alamat_pelanggan'];?></textarea>
            </div>
        </div>
    </form>
</div>


