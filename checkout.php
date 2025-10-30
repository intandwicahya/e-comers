<?php
session_start();
include 'db.php';
$_SESSION['cart'] = []; // Kosongkan keranjang setelah checkout
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Checkout Berhasil!</h2>
    <p>Terima kasih atas pembelian Anda.</p>
    <a href="index.php" class="btn btn-success">Kembali ke Beranda</a>
</div>
</body>
</html>