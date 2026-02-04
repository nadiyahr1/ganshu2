<?php 
session_start();

include 'config/koneksi.php';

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
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Form Login</h1>
                                    </div>
                                    <form method="POST" class="user">
                                        <div class="form-group row" id="login-user">
                                            <label class="col-sm-2 col-form-label">
                                                <i class="fas fa-user"></i>
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" name="username" class="form-control"
                                                placeholder="Masukkan Username Anda" required>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="login-user">
                                            <label class="col-sm-2 col-form-label">
                                                <i class="fas fa-lock"></i>
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="password" name="password" class="form-control" placeholder="Masukkan Password Anda" required>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                        <button name="login">
                                            Login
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
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = sha1($_POST['password']);

    $ambil = $koneksi->query("SELECT * FROM tb_pelanggan WHERE username_pelanggan='$username' AND pass_pelanggan='$password'");

   $akun =  $ambil->num_rows;

   if($akun==1){
    $_SESSION['pelanggan'] = $ambil->fetch_assoc();
    echo "<script>alert('Login Berhasil');</script>";
    if(isset($_SESSION['keranjang_belanja']) OR !empty($_SESSION['keranjang_belanja']))
    {
        echo "<script>location='keranjang.php';</script>";
    }else{
        echo "<script>location='pelanggan/index.php';</script>";
    }
   }else{
    echo "<script>alert('Login Gagal');</script>";
    echo "<script>location='login.php';</script>";
   }
}
?>