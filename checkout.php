<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);


include 'config/koneksi.php';

if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('TIDAK BISA MELAKUKAN CHECKOUT, HARAP LOGIN TERLEBIH DAHULU!');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];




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

    <section class="page-keranjang">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="#">Checkout</a></li>
            </ul>

            <div class="card">
                <div class="card-body">
                    <table class="table table-hover table-striped" id="tables">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Menu</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <?php if (!empty($_SESSION['keranjang_belanja'])): ?>
                            <tbody>
                                <?php
                                $no = 1;
                                $subharga = 0;
                                $menu_valid_found = false;
                                foreach ($_SESSION['keranjang_belanja'] as $id_menu => $jumlah):
                                    $ambil = $koneksi->query("SELECT * FROM tb_menu WHERE id_menu='$id_menu'");
                                    if ($ambil && $ambil->num_rows > 0):
                                        $pecah = $ambil->fetch_assoc();
                                        $subtotal = $pecah['harga'] * $jumlah;
                                        $total_pesanan = $subharga += $subtotal;
                                ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><img width="50" src="./assets/foto_menu/<?= $pecah['foto_menu']; ?>"></td>
                                            <td><?= $pecah['nm_menu']; ?></td>
                                            <td><?= $jumlah; ?></td>
                                            <td>Rp <?= number_format($pecah['harga']); ?></td>
                                            <td>Rp <?= number_format($subtotal) ?></td>

                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php if (!$menu_valid_found): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada menu valid dalam keranjang.</td>
                                    </tr>
                                <?php endif; ?>

                            <?php else: ?>
                            <tbody>
                                <tr>
                                    <td colspan="6" class="text-center">Keranjang belanja kosong.</td>
                                </tr>
                            </tbody>
                        <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Total Pesanan</th>
                                <th>Rp <?= number_format($total_pesanan); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <label>Username</label>
                            <input type="text" class="form-control" value="<?= $_SESSION['pelanggan']['username_pelanggan']; ?>" readonly>
                            <br>
                            <label>Nama</label>
                            <input type="text" class="form-control" value="<?= $_SESSION['pelanggan']['nm_pelanggan']; ?>" readonly>
                            <br>
                            <label>No Telepon</label>
                            <input type="text" class="form-control" value="<?= $_SESSION['pelanggan']['tlp_pelanggan']; ?>" readonly>
                            <br>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form action="checkout.php" method="POST" enctype="multipart/form-data">
                                <!-- Alamat -->
                                <div class="form-group">
                                    <label for="alamat_pelanggan">Alamat Pelanggan</label>
                                    <input type="text" class="form-control" value="<?= $_SESSION['pelanggan']['alamat_pelanggan']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="alamat_lain">Alamat Tambahan / Destinasi Lain (Opsional)</label>
                                    <textarea name="alamat_lain" id="alamat_lain" class="form-control"></textarea>
                                </div>

                                <!-- Jenis Pembelian -->
                                <div class="form-group">
                                    <label>Jenis Pembelian</label>
                                    <select name="jenis_pembelian" id="jenis_pembelian" class="form-control" required>
                                        <option selected disabled>-Pilih Jenis Pembelian-</option>
                                        <option value="Ambil di Tempat" data-tarif="0">Ambil di Tempat</option>
                                        <option value="Diantar" data-tarif="5000">Diantar</option>
                                    </select>
                                </div>

                                <!-- Biaya Pengiriman -->
                                <div class="form-group">
                                    <label>Biaya Pengiriman</label>
                                    <p id="tarif_pengiriman" class="font-weight-bold">Rp. 0</p>
                                </div>

                                <!-- <form onsubmit="return false;">
                                    <div class="form-group">
                                        <label for="kode_promo">Kode Promo</label>
                                        <input type="text" class="form-control" id="kode_promo" name="kode_promo" placeholder="Masukkan Kode Promo">
                                    </div>

                                        <button type="button" id="applyPromoButton" class="btn btn-primary">Terapkan Kode Promo</button>
                                    
                                </form> -->

                                <div class="form-group" onsubmit="return false;">
                                    <label for="kode_promo">Kode Promo</label>
                                    <input type="text" class="form-control" id="kode_promo" name="kode_promo" placeholder="Masukkan Kode Promo">
                                </div>

                                <button type="button" id="applyPromoButton" class="btn btn-primary">Terapkan Kode Promo</button>


                                <?php if (!empty($pesan_diskon)) : ?>
                                    <div class="alert alert-info"><?= $pesan_diskon; ?></div>
                                <?php endif; ?>

                                <!-- Total Pembayaran -->
                                <div class="form-group">
                                    <label>Total Pembayaran</label>
                                    <p id="total_pembayaran" class="font-weight-bold">Rp. <?php echo number_format($total_pesanan, 0, ',', '.'); ?></p>
                                </div>

                                <!-- Metode Pembayaran -->
                                <div class="form-group">
                                    <label>Metode Pembayaran</label>
                                    <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>
                                        <option selected disabled>-Pilih Metode Pembayaran-</option>
                                        <option value="DANA">DANA (081289599977)</option>
                                        <option value="COD">Bayar di Tempat (COD)</option>
                                    </select>
                                </div>

                                <!-- Bukti Transfer -->
                                <div class="form-group" id="bukti_transfer_group" style="display: none;">
                                    <label>Upload Bukti Transfer</label>
                                    <input type="file" name="bukti_transfer" class="form-control">
                                </div>

                                <input type="hidden" name="tarif_pengiriman" id="hidden_tarif_pengiriman">
                                <input type="hidden" name="total_pesanan" id="hidden_total_pesanan">



                                <!-- Tombol untuk Kembali dan Lanjutkan -->
                                <div class="form-group d-flex justify-content-between">
                                    <a href="keranjang.php" class="btn btn-success">Kembali ke Keranjang</a>
                                    <button name="checkout" class="btn btn-primary">Buat Pesanan</button>
                                </div>
                            </form>
                        </div>

                        <?php
                        if (isset($_POST['checkout'])) {
                            $id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
                            $alamat = $_SESSION['pelanggan']['alamat_pelanggan'];
                            $alamat_lain = $_POST['alamat_lain'];
                            $jenis_pembelian = $_POST['jenis_pembelian'];
                            $tarif_pengiriman = $_POST['tarif_pengiriman'];
                            $metode_pembayaran = $_POST['metode_pembayaran'];

                            // Promo menggunakan kode
                            if (isset($_POST['kode_promo']) && !empty($_POST['kode_promo'])) {
                                $kode_promo = $_POST['kode_promo'];
                                $cek_promo = $koneksi->query("SELECT * FROM tb_promo WHERE kode_promo = '$kode_promo' AND status_promo = 'aktif' AND NOW() BETWEEN mulai AND berakhir");

                                if ($cek_promo->num_rows > 0) {
                                    $data_promo = $cek_promo->fetch_assoc();

                                    // Pastikan total pembelian memenuhi syarat
                                    if ($total_pesanan >= $data_promo['min_pembelian']) {
                                        $diskon = $data_promo['diskon']; // Diskon dalam persen
                                        $diskon_nominal = ($total_pesanan * $diskon) / 100;
                                        $total_pesanan -= $diskon_nominal; // Kurangi total pesanan dengan diskon
                                        echo "<script>alert('Kode promo berhasil diterapkan! Diskon sebesar Rp " . number_format($diskon_nominal, 0, ',', '.') . "');</script>";
                                    } else {
                                        echo "<script>alert('Total pesanan tidak memenuhi syarat minimal pembelian kode promo. Minimal pembelian: Rp " . number_format($data_promo['min_pembelian'], 0, ',', '.') . "');</script>";
                                    }
                                } else {
                                    echo "<script>alert('Kode promo tidak valid atau sudah tidak berlaku!');</script>";
                                }
                            }

                            if (isset($kode_promo) && !empty($kode_promo) && $total_pesanan < $data_promo['min_pembelian']) {
                                echo "<script>alert('Kode promo tidak dapat digunakan karena syarat minimal pembelian tidak terpenuhi!');</script>";
                                exit();
                            }



                            $total_pembayaran = $total_pesanan + $tarif_pengiriman;

                            $bukti_transfer = null;
                            if ($metode_pembayaran === 'DANA' && isset($_FILES['bukti_transfer'])) {
                                $bukti_transfer = $_FILES['bukti_transfer']['name'];
                                $tmp_name = $_FILES['bukti_transfer']['tmp_name'];
                                move_uploaded_file($tmp_name, "./assets/bukti_transfer/" . $bukti_transfer);
                            }

                            // inisialisasi status
                            $status = 'menunggu konfirmasi';

                            $tanggal = date('Ymd'); // Format tanggal
                            $result = $koneksi->query("SELECT COUNT(*) as total FROM tb_pesanan WHERE DATE(tgl_pesan) = CURDATE()");
                            $data = $result->fetch_assoc();
                            $urutan = str_pad($data['total'] + 1, 3, '0', STR_PAD_LEFT); // Nomor urut harian
                            $nomor_pesanan = "GSH{$tanggal}{$urutan}";

                            $koneksi->query("INSERT INTO tb_pesanan(id_pelanggan,nomor_pesanan,tgl_pesan,alamat,total_pesanan,jenis_pembelian,tarif_pengiriman,total_pembayaran,metode_pembayaran,bukti_transfer,status)
                            VALUES('$id_pelanggan','$nomor_pesanan',NOW(),'$alamat_lain','$total_pesanan','$jenis_pembelian','$tarif_pengiriman','$total_pembayaran','$metode_pembayaran','$bukti_transfer','$status')");

                            $id_pesanan_baru = $koneksi->insert_id;

                            foreach ($_SESSION['keranjang_belanja'] as $id_menu => $jumlah) {
                                $ambil = $koneksi->query("SELECT * FROM tb_menu WHERE id_menu='$id_menu'");
                                $pecah = $ambil->fetch_assoc();
                                $nama = $pecah['nm_menu'];
                                $harga = $pecah['harga'];
                                $subtotal = $pecah['harga'] * $jumlah;

                                $koneksi->query("INSERT INTO tb_datapesanan(id_pesanan,id_menu,nama,harga,jumlah,subtotal) 
                                VALUES('$id_pesanan_baru','$id_menu','$nama','$harga','$jumlah','$subtotal')");

                                $koneksi->query("UPDATE tb_menu SET stok=stok-$jumlah WHERE id_menu='$id_menu'");
                            }

                            unset($_SESSION['keranjang_belanja']);
                            // Ambil dan tampilkan tanggal pesanan
                            $result = $koneksi->query("SELECT tgl_pesan FROM tb_pesanan WHERE id_pesanan = '$id_pesanan_baru'");
                            $row = $result->fetch_assoc();
                            $tanggal_pesan = $row['tgl_pesan'];

                            // Tampilkan dalam format tanggal yang benar
                            echo "Tanggal Pesanan: " . date('d F Y H:i:s', strtotime($tanggal_pesan));
                            echo "<script>alert('Pemesanan Berhasil');</script>";
                            echo "<script>location='pelanggan/index.php?page=pesanan';</script>";
                        }

                        // Inisialisasi variabel untuk diskon
                        $diskon = 0;

                        // // Promo menggunakan kode
                        // if (!empty($_POST['kode_promo'])) {
                        //     $kode_promo = $_POST['kode_promo'];
                        //     $promo = $koneksi->query("SELECT * FROM tb_promo WHERE kode_promo = '$kode_promo' AND kategori_promo = 'kode' AND status_promo = 'aktif' AND CURDATE() BETWEEN mulai AND berakhir")->fetch_assoc();

                        //     if ($promo) {
                        //         if ($total_pesanan >= $promo['min_pembelian']) {
                        //             $diskon = $promo['nilai'] / 100 * $total_pesanan;
                        //         } else {
                        //             echo "<script>alert('Total pembelian tidak memenuhi syarat promo');</script>";
                        //         }
                        //     } else {
                        //         echo "<script>alert('Kode promo tidak valid atau sudah tidak berlaku');</script>";
                        //     }
                        // }

                        // Promo otomatis
                        $promo_otomatis = $koneksi->query("SELECT * FROM tb_promo WHERE kategori_promo = 'otomatis' AND status_promo = 'aktif' AND CURDATE() BETWEEN mulai AND berakhir")->fetch_assoc();

                        if ($promo_otomatis && $total_pesanan >= $promo_otomatis['min_pembelian']) {
                            $diskon_otomatis = $promo_otomatis['nilai'] / 100 * $total_pesanan;
                            $diskon += $diskon_otomatis;
                        }

                        // Hitung total pembayaran
                        $total_pembayaran = $total_pesanan - $diskon;

                        // // if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // //     file_put_contents('debug.log', "Form POST received\n", FILE_APPEND);
                        // //     file_put_contents('debug.log', print_r($_POST, true), FILE_APPEND);
                        //     // Lanjutkan dengan proses lainnya
                        // }

                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            echo '<pre>';
                            print_r($_POST);
                            echo '</pre>';
                            exit;
                        }


                        ?>
                        <script>
                            const jenisPembelian = document.getElementById('jenis_pembelian');
                            const tarifPengirimanElement = document.getElementById('tarif_pengiriman');
                            const totalPembayaranElement = document.getElementById('total_pembayaran');
                            const metodePembayaran = document.getElementById('metode_pembayaran');
                            const buktiTransferGroup = document.getElementById('bukti_transfer_group');

                            // Total belanja awal
                            const totalBelanja = <?php echo $total_pesanan; ?>;

                            // Set default hidden input value
                            document.getElementById('hidden_tarif_pengiriman').value = 0;
                            document.getElementById('hidden_total_pesanan').value = totalBelanja;

                            // Update biaya pengiriman dan total pembayaran
                            jenisPembelian.addEventListener('change', function() {
                                const selectedOption = jenisPembelian.options[jenisPembelian.selectedIndex];
                                const tarifPengiriman = parseInt(selectedOption.getAttribute('data-tarif'), 10);

                                // Update biaya pengiriman
                                tarifPengirimanElement.textContent = 'Rp. ' + tarifPengiriman.toLocaleString('id-ID');
                                document.getElementById('hidden_tarif_pengiriman').value = tarifPengiriman;

                                // Update total pembayaran
                                const totalPembayaran = totalBelanja + tarifPengiriman;
                                totalPembayaranElement.textContent = 'Rp. ' + totalPembayaran.toLocaleString('id-ID');
                                document.getElementById('hidden_total_pesanan').value = totalPembayaran;
                            });

                            // Tampilkan form upload bukti transfer jika metode pembayaran adalah "DANA"
                            metodePembayaran.addEventListener('change', function() {
                                if (metodePembayaran.value === 'DANA') {
                                    buktiTransferGroup.style.display = 'block';
                                } else {
                                    buktiTransferGroup.style.display = 'none';
                                }
                            });
                        </script>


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

                        <!-- Penerapan Kode Promo -->
                        <script>
                            document.getElementById('applyPromoButton').addEventListener('click', function() {
                                const promoCode = document.getElementById('kode_promo').value;
                                if (promoCode) {
                                    // Kirim kode promo ke server (gunakan AJAX jika diperlukan)
                                    alert('Kode promo berhasil diterapkan!');
                                } else {
                                    alert('Harap masukkan kode promo.');
                                }
                            });
                        </script>
</body>

</html>