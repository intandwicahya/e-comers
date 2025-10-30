<?php
require 'db.php';
session_start(); // Harus ada untuk menggunakan $_SESSION

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Gunakan nama tabel dan kolom sesuai database kamu
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows) {
        $u = $res->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $u['password'])) {
            $_SESSION['user_id'] = $u['id_user']; // Sesuaikan dengan nama kolom di database
            $_SESSION['username'] = $u['username'];

            header("Location: index.php");
            exit;
        }
    }

    $msg = "Login gagal! Username atau password salah.";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1></h1>
  </header>

  <main>
    <form class="form-box" action="login.php" method="POST">
      <h2>Masuk Akun</h2>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
      <p>Belum punya akun? <a href="register.php">Daftar</a></p>

      <?php if (!empty($msg)) : ?>
        <p style="color:red;"><?= htmlspecialchars($msg) ?></p>
      <?php endif; ?>
    </form>
  </main>
</body>
</html>
