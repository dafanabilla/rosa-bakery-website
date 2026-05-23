<?php
session_start();
require 'functions.php';

// Cek apakah user login dan admin
if (!isset($_SESSION["login"]) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil data produk dari database
$produk = query("SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk</title>
    <link rel="stylesheet" href="css/admin_produk.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header>
    <a href="#" class="logo">Rosa Bakery<span>.</span></a>
    <nav class="navbar">
        <div class="dropdown">
        <a href="#" id="cart-icon" class="fas fa-ellipsis-v"></a>
        <div class="dropdown-content">
            <a href="admin.php">Data Pesanan</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    </nav>
</header>

<div class="content">
    <h1>Daftar Produk</h1>
    <a href="tambah_produk.php">+ Tambah Produk</a><br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Diskon</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        <?php $i = 1; foreach ($produk as $p): ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= htmlspecialchars($p['nama']); ?></td>
            <td>Rp <?= number_format($p['harga']); ?></td>
            <td><?= $p['stok']; ?></td>
            <td><?= $p['diskon']; ?>%</td>
            <td><img src="img/<?= $p['gambar']; ?>" width="60"></td>
            <td>
                <a href="edit_produk.php?id=<?= $p['id']; ?>">Edit</a> |
                <a href="hapus_produk.php?id=<?= $p['id']; ?>" onclick="return confirm('Yakin hapus produk ini?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>

<script>
const settingsIcon = document.getElementById('cart-icon');
const dropdown = document.querySelector('.dropdown-content');

// Toggle dropdown saat ikon diklik
settingsIcon.addEventListener('click', function(e) {
    e.preventDefault();
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

// Tutup dropdown jika klik di luar
window.addEventListener('click', function(e) {
    if (!settingsIcon.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});
</script>