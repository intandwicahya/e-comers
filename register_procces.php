<?php
require 'db.php'; // Pastikan file ini sudah menghubungkan ke database
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);

    // Validasi sederhana
    if (empty($username) || empty($password) || empty($email)) {
        $msg = "Semua field harus diisi!";
    } else {
        // Cek apakah username sudah dipakai
        $check = $conn->prepare("SELECT id_user FROM user WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $msg = "Username sudah dipakai, silakan pilih yang lain!";
        } else {
            // Hash password (gunakan PASSWORD_DEFAULT)
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan data ke database
            $stmt = $conn->prepare("INSERT INTO user (username, password, email) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hash, $email);

            if ($stmt->execute()) {
                $msg = "Registrasi berhasil! Silakan login.";
            } else {
                $msg = "Terjadi kesalahan saat registrasi: " . $conn->error;
            }

            $stmt->close();
        }

        $check->close();
    }

    $conn->close();
}
header('Location: login.php')
?>
