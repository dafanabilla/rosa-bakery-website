<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require 'functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
   echo json_encode(["status" => "error", "message" => "Anda harus login terlebih dahulu."]);
    exit;
}

$username = $_SESSION['username'];
$data = json_decode(file_get_contents("php://input"), true);


// Debug untuk cek data yg diterima
if (!$data || !isset($data['cart']) || !is_array($data['cart'])) {
    echo json_encode(["status" => "error", "message" => "Data pesanan kosong atau format salah."]);
    exit;
}

$name = mysqli_real_escape_string($conn, $data['name']);
$area = mysqli_real_escape_string($conn, $data['area']);
$address = mysqli_real_escape_string($conn, $data['address']);
$delivery_method = mysqli_real_escape_string($conn, $data['delivery_method']);
$payment = "Cash";
$cart =$data['cart'];

// Transaksi
mysqli_begin_transaction($conn);

try {
    foreach ($cart as $item) {
        $nama_produk = mysqli_real_escape_string($conn, $item['name']);
        $harga = (int)$item['price'];
        $qty = (int)$item['qty'];
        $total = $harga * $qty;
        $tanggal = date("Y-m-d H:i:s");

        $query = "INSERT INTO pesanan 
                  (username, customer_name, area, alamat_spesifik, delivery_method, payment, nama_produk, harga, qty, total, tanggal_pesan)
                  VALUES ('$username', '$name', '$area', '$address', '$delivery_method', '$payment', '$nama_produk', $harga, $qty, $total, '$tanggal' )";

        if (!mysqli_query($conn, $query)) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE nama = '$nama_produk'");

    }

    mysqli_commit($conn);
    echo json_encode(["status" => "success", "message" => "Pesanan berhasil disimpan!"]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan pesanan: " . $e->getMessage()]);
}
?>