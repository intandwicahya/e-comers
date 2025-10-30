<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Keranjang Belanja</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7f8;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    header {
      background-color: #e91e63;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    header nav a {
      color: white;
      margin-left: 1.5rem;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }
    header nav a:hover {
      color: #ffd1dc;
    }
    main {
      flex-grow: 1;
      max-width: 900px;
      margin: 2rem auto;
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    h1 {
      margin: 0;
    }
    #cart-items {
      margin-top: 1rem;
    }
    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fafafa;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 1rem;
      margin-bottom: 1rem;
      transition: box-shadow 0.3s;
    }
    .cart-item:hover {
      box-shadow: 0 0 10px rgba(233,30,99,0.2);
    }
    .cart-item p {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 600;
      color: #333;
    }
    .cart-item button {
      background: #e91e63;
      border: none;
      color: white;
      padding: 0.5rem 1rem;
      border-radius: 4px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s;
    }
    .cart-item button:hover {
      background: #b0003a;
    }
    #total {
      font-size: 1.4rem;
      font-weight: 700;
      color: #e91e63;
      text-align: right;
      margin-top: 1rem;
    }
    .checkout-btn {
      background: #e91e63;
      color: white;
      border: none;
      padding: 1rem 2rem;
      font-size: 1.2rem;
      font-weight: 700;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 2rem;
      width: 50%;
      transition: background 0.3s;
      display: block;
      text-align: center;
      text-decoration: none;
    }
    .checkout-btn:hover {
      background: #b0003a;
    }
  </style>

  <script>
    function loadCart() {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      let cartList = document.getElementById("cart-items");
      let total = 0;

      cartList.innerHTML = "";

      if (cart.length === 0) {
        cartList.innerHTML = "<p>Keranjang kosong.</p>";
        document.getElementById("total").innerText = "";
        document.getElementById("checkout-link").style.display = "none";
        return;
      }

      cart.forEach((item, index) => {
        total += item.price;

        cartList.innerHTML += `
          <div class="cart-item">
            <p>${item.product} - Rp ${item.price.toLocaleString('id-ID')}</p>
            <button onclick="removeItem(${index})">Hapus</button>
          </div>
        `;
      });

      document.getElementById("total").innerText = "Total: Rp " + total.toLocaleString('id-ID');
      document.getElementById("checkout-link").style.display = "inline-block";
    }

    function removeItem(index) {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.splice(index, 1);
      localStorage.setItem("cart", JSON.stringify(cart));
      loadCart();
    }
  </script>
</head>
<body onload="loadCart()">
  <header>
    <h1>Keranjang Belanja</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <main>
    <div id="cart-items"></div>
    <p id="total"></p>
    <a href="checkout.php" id="checkout-link" class="checkout-btn" style="display:none;">Checkout Sekarang</a>
  </main>
</body>
</html>
