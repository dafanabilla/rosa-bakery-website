<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require 'functions.php';

// Cek apakah user sudah login
if (!isset($_SESSION["login"]) )  {
    header("Location: login.php");
    exit;
}

if ($_SESSION['username'] !== 'admin') {
    echo "Anda tidak memiliki akses ke halaman ini.";
    exit;
}



$pesanan_result = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY tanggal_pesan ASC");

// Buat array kosong untuk menyimpan data pesanan
$pesanan = [];
if ($pesanan_result) {
    while ($row = mysqli_fetch_assoc($pesanan_result)) {
        $pesanan[] = $row;
    }
} else{
    // Jika query gagal, tampilkan error
    echo "Error query: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header>
    
    <a href="#" class="logo">Rosa Bakery<span>.</span></a>

    <nav class="navbar">
        <div class="dropdown">
        <a href="#" id="cart-icon" class="fas fa-ellipsis-v"></a>
        <div class="dropdown-content">
            <a href="admin_produk.php">Kelola Produk</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    </nav>
</header>

    <div class="content">
        <h1>Data Pesanan</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Nama Costumer</th>
            <th>Alamat</th>
            <th>Alamat Spesifik</th>
            <th>Metode</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Tanggal</th>
        </tr>

        <?php if (empty($pesanan)) : ?>
    <tr>
        <td colspan="7">Tidak ada data pesanan.</td>
    </tr>
    <?php else: ?>
         <?php $i = 1; foreach($pesanan as $row): ?>
    <tr>
    <td><?= $i++; ?></td> 
    <td><?= $row['username'] ?></td> 
    <td><?= $row['customer_name'] ?></td>
    <td><?= $row['area'] ?></td> 
    <td><?= $row['alamat_spesifik'] ?></td>
    <td><?= $row['delivery_method'] ?></td>
    <td><?= htmlspecialchars($row['nama_produk']); ?></td>
    <td>Rp <?= number_format($row['harga']); ?></td>
    <td><?= $row['qty']; ?></td>
    <td>Rp <?= number_format($row['total']); ?></td>
    <td>
  <?= date("d M Y, H:i:s", strtotime($row['tanggal_pesan'])); ?>
</td>
    </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </table>
        
       
    

    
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
