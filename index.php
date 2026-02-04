<?php
session_start();

include 'config/koneksi.php';

$menu = array();

$ambil = $koneksi->query("SELECT * FROM tb_menu JOIN tb_kategori ON tb_menu.id_kategori=tb_kategori.id_kategori");

while ($pecah = $ambil->fetch_assoc()) {
  $menu[] = $pecah;
}

// Mengambil 5 ulasan terbaru dari database
$ulasanTerbaru = $koneksi->query("SELECT tb_ulasan.ulasan, tb_pelanggan.nm_pelanggan 
    FROM tb_ulasan 
    JOIN tb_pesanan ON tb_ulasan.id_pesanan = tb_pesanan.id_pesanan
    JOIN tb_pelanggan ON tb_pesanan.id_pelanggan = tb_pelanggan.id_pelanggan
    ORDER BY tb_ulasan.tanggal_ulasan DESC 
    LIMIT 5");

 // proses kirim pesan
 if (isset($_POST['kirim'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $telp = $_POST['telp'];
  $pesan = $_POST['pesan'];

  $koneksi->query("INSERT INTO tb_pesan (nama,email,telepon,isi_pesan)
                  VALUES ('$nama', '$email', '$telp', '$pesan')");
  
  echo "<script>alert('Pesan Terkirim');</script>";
  echo "<script>location='kontak.php';</script>";
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mie Ganshu - Kisaran</title>
  <!-- Custom fonts for this template-->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- CSS Owl Carousel -->
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">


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

  <!-- Banner/Carousel Section Start -->
  <!-- <div id="carouselExampleInterval" class="carousel slide" data-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active" data-interval="3000">
      <img src="assets/foto/banner11.jpeg" class="d-block w-100">
    </div>
    <div class="carousel-item" data-interval="2000">
      <img src="assets/foto/banner22.jpeg" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="assets/foto/banner3.jpeg" class="d-block w-100">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-target="#carouselExampleInterval" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-target="#carouselExampleInterval" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </button>
</div> -->
  <!-- HOME SECTION Start -->
  <section id="home">
    <div class="content">
      <h3>Kenapa Semua Orang Suka Mie Ganshu? <br>Datang dan Rasakan</h3>
      <p>Lezatnya Mie Ganshu tidak tertandingi ! 
        <br>Rasakan sendiri sensasi rasa autentik yang membuat semua orang jatuh cinta
        <br>pada suapan pertama.
      </p>
      <button id="btn" href="#menu">Beli Sekarang</button>

    </div>
  </section>
  <!-- HOME SECTION End -->
  <!-- Banner/Carousel Section End -->

  <!-- TENTANG KAMI Start -->
  <div class="about" id="about">
    <div class="container">
      <div class="heading">Tentang <span>Kami</span></div>
      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <img src="assets/foto/galeri3.jpeg" alt="">
          </div>
        </div>
        <div class="col-md-6 mt-5">
          <h3>Restoran Mie Ganshu</h3>
          <p class="py-3">Restoran Mie Gansu adalah restoran yang terkenal di kawasan Jl.Setia Budi, Kisaran Timur, Kab.Asahan sumatera utara, tepat di daerah Pendidikan. Pemilik restoran membuka usaha ini sejak tahun 2022, yang mana pada saat itu popularitas makanan jepang di Indonesia lagi naik daun. Sehingga pemilik berfikir membuka usaha makanan khas jepang. Dengan menawarkan berbagai menu mie khas dengan cita rasa otentik. Restoran ini telah beroperasi selama 2 tahun dan memiliki pelanggan yang loyal.
          </p>
        </div>
      </div>
    </div>
  </div>
  <!-- Tentang Kami END -->


  <!-- Daftar Menu START -->
  <section class="menu" id="menu">
    <div class="heading2">Daftar <span>Menu</span></div>
    <div class="container" id="container2">
      <div class="row">
        <?php foreach ($menu as $key => $value): ?>
          <div class="col-md-4">
            <div class="card">
              <img src="assets/foto/<?= $value['foto_menu']; ?>" alt="">
              <div class="card-body">
                <!-- <div class="star text-center">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                </div> -->
                <h3><?= $value['nm_menu']; ?></h3>
                <p>Kategori: <?= $value['nm_kategori']; ?>
                  <span class="<?= $value['stok'] > 0 ? 'available' : 'not-available'; ?>">
                    <?= $value['stok'] > 0 ? 'Tersedia' : 'Habis'; ?>
                  </span>
                </p>
                <p>Rp <?= number_format($value['harga']); ?><span>
                    <!-- <a href="beli.php?idmenu=<?= $value['id_menu']; ?>"> <i class="fas fa-shopping-cart"></i></a> -->
                    <div class="text-center">
                      <?php if ($value['stok'] > 0): ?>
                        <a href="beli.php?idmenu=<?= $value['id_menu']; ?>" class="add-to-cart-btn">
                          <i class="fas fa-shopping-cart"></i> Masukkan ke Keranjang
                        </a>
                      <?php else: ?>
                        <span class="disabled-btn">
                          <i class="fas fa-shopping-cart"></i> Masukkan ke Keranjang
                        </span>
                      <?php endif; ?>
                    </div>
                  </span>
                </p>
              </div>
            </div>
          </div>
        <?php endforeach ?>
      </div>
    </div>
  </section>
  <!-- Daftar Menu END -->


  <!-- PROMO Start -->
  <section class="promo" id="promo">
    <div class="container">
      <div class="heading4">Promo <span>Kami</span></div>
      <div class="promo-slider-container"
        <div class="promo-slider">
        <?php
          $query = "SELECT * FROM tb_promo WHERE status_promo = 'aktif'";
          $result = $koneksi->query($query);

          while ($promo = $result->fetch_assoc()) {
          ?>
            <div class="promo-item">
              <img src="assets/foto_promo/<?php echo $promo['foto_promo']; ?>" alt="<?php echo $promo['nama_promo']; ?>" />
              <div class="promo-overlay">
                <a href="pelanggan/detail_promo.php?id=<?php echo $promo['id_promo']; ?>" class="btn-detail">Lihat Detail</a>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </section>
  <!-- PROMO End -->

  <!-- Kontak START -->
  <section class="kontak" id="kontak">
    <div class="container">
      <div class="row">
        <div class="col-md-6 kontak-form">
          <div class="heading3">
            Kontak <span>Kami</span>
          </div>
          <form method="post">
            <div class="card">
              <div class="card-body">
                <div class="form-group row">
                  <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" aria-label="default input example">
                </div>
                <div class="form-group row">
                  <input type="email" name="email" class="form-control" placeholder="Email">
                </div>
                <div class="form-group row">
                  <input type="number" name="telp" class="form-control" placeholder="No. Telp">
                </div>
                <div class="form-group row">
                  <textarea type="text" name="pesan" class="form-control" placeholder="Pesan Anda"></textarea>
                </div>
              </div>
              <button name="kirim" id="kontak-btn">Kirim</button>


          </form>
        </div>
        <div class="col-md-6"></div>
      </div>

  </section>

 

  <!-- Kontak END -->


  <section class="ulasan">
    <div class="container my-4">
      <div class="heading6">Ulasan <span>Pelanggan</span></div>
      <div class="owl-carousel owl-theme">
        <?php
        // Mengambil 5 ulasan terbaru dari database
        $ulasanTerbaru = $koneksi->query("SELECT tb_ulasan.ulasan, tb_pelanggan.nm_pelanggan 
          FROM tb_ulasan 
          JOIN tb_pesanan ON tb_ulasan.id_pesanan = tb_pesanan.id_pesanan
          JOIN tb_pelanggan ON tb_pesanan.id_pelanggan = tb_pelanggan.id_pelanggan
          ORDER BY tb_ulasan.tanggal_ulasan DESC 
          LIMIT 5");
        ?>
        <?php while ($ulasan = $ulasanTerbaru->fetch_assoc()): ?>
          <div class="item">
            <div class="ulasan-box">
              <h6><?= $ulasan['nm_pelanggan']; ?></h6>
              <p>"<?= substr($ulasan['ulasan'], 0, 100); ?>..."</p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>



  <!-- <div class="container my-4">
    <h5>Ulasan Terbaru</h5>
    
  </div> -->


  <!-- Footer START -->
  <footer id="footer">
    <div class="footer-logo text-center"><img src="assets/foto/logo_ganshu.png" alt=""></div>
    <div class="social-links text-center">
      <i class="fab fa-whatsapp"></i>
      <i class="fab fa-facebook-f"></i>
      <a href="https://www.instagram.com/mie.ganshu/"><i class="fab fa-instagram"></i></a>
      <i class="fab fa-pinterest-p"></i>
      <i class="fab fa-youtube"></i>

    </div>
    <div class="credite text-center">
      Designed By <a href="#"> Rosyidatun Nadiyah</a>
    </div>
    <div class="copyright text-center">
      &copy; Copyright <strong><span>Mie Ganshu</span></strong>. All Rights Reserved
    </div>
  </footer>
  <!-- Footer END -->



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

  <!-- JS Owl Carousel -->
  <script src="assets/js/owl.carousel.min.js"></script>

  <script>
    $(document).ready(function() {
      $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        responsive: {
          0: {
            items: 1
          },
          600: {
            items: 2
          },
          1000: {
            items: 3
          }
        }
      });
    });
  </script>

  <script>
    // Ambil semua elemen navigasi (termasuk tombol "Beli Sekarang")
    const navLinks = document.querySelectorAll('.navbar-menu a, #btn');

    // Tambahkan event listener untuk setiap elemen navigasi
    navLinks.forEach(link => {
      link.addEventListener('click', (event) => {
        event.preventDefault();
        const targetId = link.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        targetElement.scrollIntoView({
          behavior: 'smooth'
        });
      });
    });
  </script>

  <!-- Script Rating
  <script>
    document.querySelectorAll('.star').forEach(star => {
      star.addEventListener('click', function() {
        let value = this.getAttribute('data-value');
        document.getElementById('selected-rating').value = value;

        // Hapus kelas 'selected' dari semua bintang
        document.querySelectorAll('.star').forEach(s => s.classList.remove('selected'));

        // Tambahkan kelas 'selected' ke bintang yang dipilih dan semua bintang sebelumnya
        this.classList.add('selected');
        let previousSibling = this.previousElementSibling;
        while (previousSibling) {
          previousSibling.classList.add('selected');
          previousSibling = previousSibling.previousElementSibling;
        }
      });
    });
  </script> -->




</body>

</html>