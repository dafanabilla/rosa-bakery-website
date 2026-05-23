<?php
session_start();
require 'functions.php';

// Cek login dan pastikan user adalah admin
if (!isset($_SESSION["login"]) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus dari tabel produk
    $query = "DELETE FROM produk WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Produk berhasil dihapus!');
            window.location.href = 'admin_produk.php';
        </script>";
    } else {
        echo "Gagal menghapus produk: " . mysqli_error($conn);
    }
} else {
    echo "ID produk tidak ditemukan.";
}
