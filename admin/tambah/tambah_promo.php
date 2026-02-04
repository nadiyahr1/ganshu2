<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Tambah Promo</b></h5>
</div>

<form method="post" enctype="multipart/form-data">
    <div class="card-shadow bg-white">
        <div class="card-body">
            <div class="form-group row">
                <label for="nama_promo" class="col-sm-3 col-form-label">Nama Promo</label>
                <div class="col-sm-9">
                    <input type="text" name="nama_promo" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label for="foto" class="col-sm-3 col-form-label">Foto Promo</label>
                <div class="col-sm-9">
                    <input type="file" name="foto" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi Promo</label>
                <div class="col-sm-9">
                    <textarea type="text" name="deskripsi" class="form-control" required>
                    </textarea>
                </div>
            </div>

            <div class="form-group row">
                <label for="kategori" class="col-sm-3 col-form-label">Kategori Promo</label>
                <div class="col-sm-9">
                    <select class="form-select" id="kategori" name="kategori" required onchange="toggleKodePromo()">
                        <option selected disabled>-Pilih Kategori Promo-</option>
                        <option value="kode">Menggunakan Kode</option>
                        <option value="otomatis">Otomatis</option>
                    </select>
                </div>
            </div>

            <div class="form-group row" id="kodePromoGroup" style="display: none;">
                <label for="kode_promo" class="col-sm-3 col-form-label">Kode Promo</label>
                <div class="col-sm-9">
                    <input type="text" name="kode_promo" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label for="nilai" class="col-sm-3 col-form-label">Nilai Promo</label>
                <div class="col-sm-9">
                    <input type="number" name="nilai" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label for="min_pembelian" class="col-sm-3 col-form-label">Minimal Pembelian</label>
                <div class="col-sm-9">
                    <input type="number" name="min_pembelian" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label for="mulai" class="col-sm-3 col-form-label">Mulai</label>
                <div class="col-sm-9">
                    <input type="date" name="mulai" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label for="berakhir" class="col-sm-3 col-form-label">Berakhir</label>
                <div class="col-sm-9">
                    <input type="date" name="berakhir" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label for="status" class="col-sm-3 col-form-label">Status</label>
                <div class="col-sm-9">
                    <select class="form-select" id="status" name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-11">
                        <button type="submit" name="submit" class="btn btn-sm btn-success">Simpan</button>
                    </div>
                    <div class="col-md-1 text-right">
                        <a href="index.php?halaman=data_promo" class="btn btn-sm btn-danger">Kembali</a>
                    </div>
                </div>
            </div> 
        </div>

        
    </div>
    <!-- <div class="mb-3" id="kodePromoGroup" style="display: none;">
        <label for="kode_promo" class="form-label">Kode Promo</label>
        <input type="text" class="form-control" id="kode_promo" name="kode_promo">
    </div> -->
    <!-- <button type="submit" class="btn btn-primary" name="submit">Simpan Promo</button> -->
</form>



<!-- PROSES SIMPAN DATA -->
<?php

if (isset($_POST['submit'])) {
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

    // Simpan ke database
    move_uploaded_file($lokasi_foto, "../assets/foto_promo/" . $nama_foto);
    $koneksi->query("INSERT INTO tb_promo (nama_promo, foto_promo, deskripsi_promo, kategori_promo, kode_promo, nilai, min_pembelian, mulai, berakhir, status_promo) 
              VALUES ('$nama_promo', '$nama_foto', '$deskripsi', '$kategori', " . ($kode_promo ? "'$kode_promo'" : "NULL") . ", '$nilai', '$min_pembelian', '$mulai', '$berakhir', '$status')");

    echo "<script>alert('Promo berhasil ditambahkan');</script>";
    echo "<script>location='index.php?halaman=data_promo';</script>";
}

?>