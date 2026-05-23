<?php
session_start();
require 'functions.php';

// Cek login & admin
if (!isset($_SESSION["login"]) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil ID produk dari URL
if (!isset($_GET['id'])) {
    echo "ID produk tidak ditemukan.";
    exit;
}

$id = $_GET['id'];

// Ambil data produk dari database
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit;
}

// Proses form ketika disubmit
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $gambar = $_POST['gambar']; // Nama file saja, tanpa upload dulu
    $stok = $_POST['stok'];


    $query = "UPDATE produk SET
                nama = '$nama',
                harga = $harga,
                diskon = $diskon,
                gambar = '$gambar',
                stok   = $stok
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Data produk berhasil diubah!');
            window.location.href = 'admin_produk.php';
        </script>";
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/edit_produk.css">
</head>
<body>
    <h1>Edit Produk</h1>
    <form method="post">
        <ul>
            <li>
                <label>Nama produk:</label>
                <input type="text" name="nama" value="<?= $produk['nama']; ?>" required>
            </li>
            <li>
                <label>Harga:</label>
                <input type="number" name="harga" value="<?= $produk['harga']; ?>" required>
            </li>
            <li>
                <label>Diskon (%):</label>
                <input type="number" name="diskon" value="<?= $produk['diskon']; ?>" required>
            </li>
            <li>
                <label>Gambar (nama file):</label>
                <input type="text" name="gambar" value="<?= $produk['gambar']; ?>" required>
                <p style="font-size: 0.9em; color: gray;">Contoh: rotikeju.png</p>
            </li>
            <li>
                <label>Stok:</label>
                <input type="number" name="stok" value="<?= $produk['stok']; ?>" required>
            </li>
            <li>
                <button type="submit" name="submit">Simpan Perubahan</button>
            </li>
            
        </ul>
    </form>
    <a href="admin_produk.php" style="display:inline-block; margin-top:20px;">← Kembali ke daftar produk</a>
</body>
</html>
