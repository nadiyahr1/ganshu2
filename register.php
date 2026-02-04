<?php

include 'config/koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Ganshu - Kisaran</title>
    <!-- Custom fonts for this template-->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navbar Start -->
    <?php include 'layout/navbar.php' ?>
    <!-- Navbar End -->

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="p-3">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Daftar Akun</h1>
                                    </div>
                                    <form method="POST" enctype="multipart/form-data" class="user">
                                        <div class="form-group row" id="register-user">
                                            <label class="col-sm-4 col-form-label">
                                                <p>Nama</p>
                                            </label>
                                            <div class="col-sm-8">
                                                <input type="text" name="nama" class="form-control"
                                                    placeholder="Masukkan Nama Lengkap Anda" required>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="register-user">
                                            <label class="col-sm-4 col-form-label">
                                                <p>Username</p>
                                            </label>
                                            <div class="col-sm-8">
                                                <input type="text" name="username" class="form-control"
                                                    placeholder="Masukkan Username Anda" required>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="register-user">
                                            <label class="col-sm-4 col-form-label">
                                                <p>Email</p>
                                            </label>
                                            <div class="col-sm-8">
                                                <input type="email" name="email" class="form-control"
                                                    placeholder="Masukkan Email Anda">
                                            </div>
                                        </div>
                                        <div class="form-group row" id="register-user">
                                            <label class="col-sm-4 col-form-label">
                                                <p>Password</p>
                                            </label>
                                            <div class="col-sm-8">
                                                <input type="password" name="password" class="form-control" placeholder="Masukkan Password Anda" required>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="register-user">
                                            <label class="col-sm-4 col-form-label">
                                                <p>No. Telp</p>
                                            </label>
                                            <div class="col-sm-8">
                                                <input type="number" name="telp" class="form-control"
                                                    placeholder="Masukkan No. Telp Anda" required>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="register-user">
                                            <label class="col-sm-4 col-form-label">
                                                <p>Alamat</p>
                                            </label>
                                            <div class="col-sm-8">
                                                <textarea type="text" name="alamat" class="form-control"
                                                    placeholder="Masukkan Alamat Anda"></textarea>
                                            </div>
                                        </div>
                                        <div class="text-center pt-1">
                                            <button name="register">
                                                Daftar
                                            </button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>
    <script src="assets/js/main.js"></script>

    <!-- Page level plugins -->
    <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="assets/js/demo/datatables-demo.js"></script>
</body>

</html>

<!-- PROSES LOGIN -->
<?php
if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = sha1($_POST['password']);
    $telp = $_POST['telp'];
    $alamat = $_POST['alamat'];

    $ambil = $koneksi->query("SELECT * FROM tb_pelanggan WHERE username_pelanggan='$username'");
    $ada_un = $ambil->num_rows;
    if ($ada_un == 1) {
        echo "<script>alert('Pendaftaran Gagal, Username Sudah Digunakan!');</script>";
        echo "<script>location='register.php';</script>";
    } else {
        $koneksi->query("INSERT INTO tb_pelanggan (username_pelanggan,nm_pelanggan,email_pelanggan,pass_pelanggan,tlp_pelanggan,alamat_pelanggan)
        VALUES('$username', '$nama', '$email', '$password', '$telp', '$alamat')");

        echo "<script>alert('Pendaftaran Berhasil!');</script>";
        echo "<script>location='login.php';</script>";
    }
}



?>