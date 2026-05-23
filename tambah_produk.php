<?php
session_start();
require 'functions.php';

// Cek login & admin
if (!isset($_SESSION["login"]) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Proses form jika disubmit
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok   = (int) $_POST['stok']; 
    $diskon = $_POST['diskon'];
    $gambar = $_POST['gambar']; // hanya nama file

    if ($harga < 0) $harga = 0;
    if ($stok < 0) $stok = 0;
    if ($diskon < 0) $diskon = 0;

    $query = "INSERT INTO produk (nama, harga, stok, diskon, gambar)
              VALUES ('$nama', $harga, $stok, $diskon, '$gambar')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Produk berhasil ditambahkan!');
            window.location.href = 'admin_produk.php';
        </script>";
    } else {
        echo "Gagal menambahkan produk: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="css/tambah_produk.css"> <!-- Ganti jika punya file CSS admin -->
</head>
<body>

    <h1>Tambah Produk</h1>

    <form method="post">
        <ul>
            <li>
                <label>Nama produk :</label>
                <input type="text" name="nama" required>
            </li>
            <li>
                <label>Harga :</label>
                <input type="number" name="harga" required>
            </li>
            <li>
                <label>Stok (jumlah) :</label>
                <input type="number" name="stok" required min="0" step="1" value="0">
            </li>
            <li>
                <label>Diskon (%) :</label>
                <input type="number" name="diskon" required>
            </li>
            <li>
                <label>Gambar (nama file) :</label>
                <input type="text" name="gambar" required>
                <p style="font-size: 0.9em; color: gray;">Contoh: rotikeju.png</p>
            </li>
            <li>
                <button type="submit" name="submit">Tambah Produk</button>
            </li>
        </ul>
    </form>

    <a href="admin_produk.php" style="display:inline-block; margin-top:20px;">← Kembali ke daftar produk</a>

</body>
</html>
