<!DOCTYPE html>
<html>
<head>
  <title>Daftar Produk</title>
  <link rel="stylesheet" href="style.css">
  <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MyShop</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body onload="checkLogin()">
  <header>
  
    <nav>
      
    </nav>
  </header>     

  <main>
    <section class="products" id="product-list">
      <!-- Produk akan dimuat via JavaScript -->
    </section>
  <!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <script>
    // Simpel cart pake localStorage
    function addToCart(product, price) {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.push({ product, price });
      localStorage.setItem("cart", JSON.stringify(cart));
      alert(product + " ditambahkan ke keranjang!");
    }
  </script>
</head>
<body>
  <header>
    <h1>E-Commerce</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="cart.php">Keranjang</a>
      <a href="login.php">Login</a>
    </nav>
  </header>
    </div>
  </main>
    <!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Commerce</title>
  <link rel="stylesheet" href="style.css">
  <script>
    // Simpel cart pake localStorage
    function addToCart(product, price) {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.push({ product, price });
      localStorage.setItem("cart", JSON.stringify(cart));
      alert(product + " ditambahkan ke keranjang!");
    }
  </script>
</head>
<body>
  <main>
    <h2>Produk</h2>
    <div class="products">
      <div class="product-card">
        <img src="img/nacific-4988-9908982-2.webp" alt="Produk 1">
        <h3>lipin</h3>
        <p>Rp 100.000</p>
        <button onclick="addToCart('Produk 1', 100000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download (1).jpeg" alt="Produk 2">
        <h3>pencil alis</h3>
        <p>Rp 150.000</p>
        <button onclick="addToCart('Produk 2', 150000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/id-11134207-7r98q-lvpo6optrqzi1d.jpeg" alt="Produk 3">
        <h3>kutek</h3>
        <p>Rp 200.000</p>
        <button onclick="addToCart('Produk 3', 200000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download (3).jpeg" alt="Produk 2">
        <h3>jepit rambut</h3>
        <p>Rp 150.000</p>
        <button onclick="addToCart('Produk 2', 150000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download (4).jpeg" alt="Produk 3">
        <h3>hijab</h3>
        <p>Rp 200.000</p>
        <button onclick="addToCart('Produk 3', 200000)">Tambah ke Keranjang</button>
      </div>
     <div class="products">
      <div class="product-card">
        <img src="img/download.jpeg" alt="Produk 1">
        <h3>flashoos</h3>
        <p>Rp 100.000</p>
        <button onclick="addToCart('Produk 1', 100000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/pixy-5873-9014603-1.webp" alt="Produk 2">
        <h3>maskara</h3>
        <p>Rp 150.000</p>
        <button onclick="addToCart('Produk 2', 150000)">Tambah ke Keranjang</button>
      </div>
      <div class="products">
      <div class="product-card">
        <img src="img/images.jpeg" alt="Produk 1">
        <h3>blus on</h3>
        <p>Rp 100.000</p>
        <button onclick="addToCart('Produk 1', 100000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download (2).jpeg" alt="Produk 2">
        <h3>baju</h3>
        <p>Rp 150.000</p>
        <button onclick="addToCart('Produk 2', 150000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download (1) copy.jpeg" alt="Produk 3">
        <h>rok cantik</h3>
        <p>Rp 200.000</p>
        <button onclick="addToCart('Produk 3', 200000)">Tambah ke Keranjang</button>
  </div>
      <!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Commerce</title>
  <link rel="stylesheet" href="style.css">
  <script>
    // Simpel cart pake localStorage
    function addToCart(product, price) {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.push({ product, price });
      localStorage.setItem("cart", JSON.stringify(cart));
      alert(product + " ditambahkan ke keranjang!");
    }
  </script>
</head>
<body>
  </header>
  <main>
</head>
  <div class="produk">
    <?php
      include "db.php";
      $result = mysqli_query($conn, "SELECT * FROM products");
      while($row = mysqli_fetch_assoc($result)) {
        echo "<div class='card'>";
        echo "<img src='".$row['image_url']."' width='100'><br>";
        echo "<h3>".$row['name']."</h3>";
        echo "<p>".$row['price']."</p>";
        echo "<a href='cart.php?id=".$row['id_product']."'>Tambah ke Keranjang</a>";
        echo "</div>";
      }
    ?>
  </div>
  
