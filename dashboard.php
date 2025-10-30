<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard - MyShop</title>
</head>
<body>
  <h1>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
  <p>Ini halaman dashboard kamu.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
