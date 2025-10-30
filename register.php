<?php
require 'db.php';
session_start();

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Validasi konfirmasi password
    if ($password !== $confirm) {
        $msg = "Konfirmasi password tidak cocok.";
    } else {
        // Cek apakah email atau username sudah ada
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $msg = "Email atau Username sudah digunakan.";
        } else {
            // Hash password dan simpan
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (email, username, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $username, $hashedPassword);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['username'] = $username;

                header("Location: index.php");
                exit;
            } else {
                $msg = "Gagal mendaftar. Silakan coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1></h1>
  </header>

  <main>
    <form class="form-box" action="register.php" method="POST">
      <h2>Daftar Akun</h2>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
      <button type="submit">Daftar</button>
      <p>Sudah punya akun? <a href="login.php">Login</a></p>

      <?php if (!empty($msg)) : ?>
        <p style="color:red;"><?= htmlspecialchars($msg) ?></p>
      <?php endif; ?>
    </form>
  </main>
</body>
</html>
