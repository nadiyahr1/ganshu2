<!-- Page Heading -->



<?php
$id_pesanan = intval($_GET['id']);
$ambil = $koneksi->query("SELECT * FROM tb_pesanan WHERE id_pesanan='$id_pesanan'");
$pesanan = $ambil->fetch_assoc();

$menus = $koneksi->query("SELECT * FROM tb_datapesanan JOIN tb_menu ON tb_datapesanan.id_menu = tb_menu.id_menu WHERE id_pesanan='$id_pesanan'");


// var_dump($id_pesanan); // Untuk memastikan id_pesanan yang diambil benar
// while ($menu = $menus->fetch_assoc()) {
//     var_dump($menu); // Untuk melihat menu yang diambil
// }


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ulasan = $koneksi->real_escape_string($_POST['ulasan']);
    $id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
    
    $koneksi->query("INSERT INTO tb_ulasan (id_pesanan, id_pelanggan, ulasan) VALUES ('$id_pesanan', '$id_pelanggan', '$ulasan')");
    
    foreach ($_POST['ratings'] as $id_menu => $rating) {
        $koneksi->query("INSERT INTO tb_rating_menu (id_pesanan, id_menu, rating) VALUES ('$id_pesanan', '$id_menu', '$rating')");
    }

    header('Location: index.php?page=pesanan');
}
?>

<div class="shadow p-3 mb-3 bg-white rounded">
    <h5><b>Penilaian untuk pesanan #<?= $pesanan['nomor_pesanan']; ?></b></h5>
</div>

<div class="shadow p-3 mb-3 bg-white roundd">
    <form method="POST">
    <h5>Ulasan Anda</h5>
    <textarea name="ulasan" required class="form-control"></textarea>
    <h5 class="mt-3">Rating Menu</h5>

    

    <table class="table">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($menu = $menus->fetch_assoc()): ?>
            <tr>
                <td><?= $menu['nm_menu']; ?></td>
                <td>
                    <div class="rating">
                        <input type="radio" name="ratings[<?= $menu['id_menu']; ?>]" id="5<?= $menu['id_menu']; ?>" value="5">
                        <label for="5<?= $menu['id_menu']; ?>">☆5  </label>
                        <input type="radio" name="ratings[<?= $menu['id_menu']; ?>]" id="4<?= $menu['id_menu']; ?>" value="4">
                        <label for="4<?= $menu['id_menu']; ?>">☆4  </label>
                        <input type="radio" name="ratings[<?= $menu['id_menu']; ?>]" id="3<?= $menu['id_menu']; ?>" value="3">
                        <label for="3<?= $menu['id_menu']; ?>">☆3  </label>
                        <input type="radio" name="ratings[<?= $menu['id_menu']; ?>]" id="2<?= $menu['id_menu']; ?>" value="2">
                        <label for="2<?= $menu['id_menu']; ?>">☆2  </label>
                        <input type="radio" name="ratings[<?= $menu['id_menu']; ?>]" id="1<?= $menu['id_menu']; ?>" value="1" required>
                        <label for="1<?= $menu['id_menu']; ?>">☆1  </label>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <button type="submit" class="btn btn-primary mt-3">Kirim Ulasan</button>
    <a href="index.php?page=pesanan" class="btn btn-secondary mt-3">Kembali</a>
</form>
</div>



