<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Katalog Sepatu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .product-img {
      transition: transform 0.4s ease;
    }
    .product-img:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body class="bg-gray-50">
  <nav class="bg-blue-600 text-white p-4 flex justify-between items-center">
    <h1 class="font-bold text-xl">E-Sepatu</h1>
    <div>
      <a href="order_history.php" class="hover:underline mr-4">Riwayat Pesanan</a>
      <a href="logout.php" class="hover:underline">Logout</a>
    </div>
  </nav>

  <section class="p-10">
    <h2 class="text-3xl font-semibold text-center mb-10">Katalog Sepatu</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
      <!-- Produk 1 -->
      <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition">
        <img src="https://i.pinimg.com/1200x/9a/cb/17/9acb17d710d717de5f6e12d30152330d.jpg" 
             alt="Nike Air Zoom" class="product-img h-60 w-full object-cover">
        <div class="p-5 text-center">
          <h3 class="text-xl font-semibold mb-1">Nike Air Zoom</h3>
          <p class="text-yellow-500 mb-2">⭐⭐⭐⭐☆</p>
          <p class="text-gray-600 mb-3">Rp 950.000</p>
          <form method="POST" action="order.php">
            <input type="hidden" name="product_name" value="Nike Air Zoom">
            <input type="hidden" name="total_price" value="950000">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
              Pesan Sekarang
            </button>
          </form>
        </div>
      </div>

      <!-- Produk 2 -->
      <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition">
        <img src="https://i.pinimg.com/1200x/59/04/97/5904971dd59bae83b4c4b370b8af8185.jpg" 
             alt="Adidas Ultraboost" class="product-img h-60 w-full object-cover">
        <div class="p-5 text-center">
          <h3 class="text-xl font-semibold mb-1">Adidas Ultraboost</h3>
          <p class="text-yellow-500 mb-2">⭐⭐⭐⭐⭐</p>
          <p class="text-gray-600 mb-3">Rp 1.200.000</p>
          <form method="POST" action="order.php">
            <input type="hidden" name="product_name" value="Adidas Ultraboost">
            <input type="hidden" name="total_price" value="1200000">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
              Pesan Sekarang
            </button>
          </form>
        </div>
      </div>

      <!-- Produk 3 -->
      <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition">
        <img src="https://i.pinimg.com/736x/62/bf/bf/62bfbf4655ea289b4b3cfb67c4d8ac4c.jpg" 
             alt="Converse All Star" class="product-img h-60 w-full object-cover">
        <div class="p-5 text-center">
          <h3 class="text-xl font-semibold mb-1">Converse All Star</h3>
          <p class="text-yellow-500 mb-2">⭐⭐⭐⭐☆</p>
          <p class="text-gray-600 mb-3">Rp 750.000</p>
          <form method="POST" action="order.php">
            <input type="hidden" name="product_name" value="Converse All Star">
            <input type="hidden" name="total_price" value="750000">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
              Pesan Sekarang
            </button>
          </form>
        </div>
      </div>

      <!-- Produk 4 -->
      <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition">
        <img src="https://i.pinimg.com/1200x/5a/60/14/5a60143d6c99a66ca7f2fd919a3914fe.jpg" 
             alt="Puma Running Shoes" class="product-img h-60 w-full object-cover">
        <div class="p-5 text-center">
          <h3 class="text-xl font-semibold mb-1">Puma Running Shoes</h3>
          <p class="text-yellow-500 mb-2">⭐⭐⭐⭐⭐</p>
          <p class="text-gray-600 mb-3">Rp 890.000</p>
          <form method="POST" action="order.php">
            <input type="hidden" name="product_name" value="Puma Running Shoes">
            <input type="hidden" name="total_price" value="890000">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
              Pesan Sekarang
            </button>
          </form>
        </div>
      </div>

      <!-- Produk 5 -->
      <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition">
        <img src="https://i.pinimg.com/736x/92/09/ad/9209ad8ade222f54103827c18545001c.jpg" 
             alt="New Balance 550" class="product-img h-60 w-full object-cover">
        <div class="p-5 text-center">
          <h3 class="text-xl font-semibold mb-1">New Balance 550</h3>
          <p class="text-yellow-500 mb-2">⭐⭐⭐⭐☆</p>
          <p class="text-gray-600 mb-3">Rp 980.000</p>
          <form method="POST" action="order.php">
            <input type="hidden" name="product_name" value="New Balance 550">
            <input type="hidden" name="total_price" value="980000">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
              Pesan Sekarang
            </button>
          </form>
        </div>
      </div>

      <!-- Produk 6 -->
      <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition">
        <img src="https://i.pinimg.com/1200x/77/bc/aa/77bcaae2aef20f0e266ce66c60763fde.jpg" 
             alt="Vans Old Skool" class="product-img h-60 w-full object-cover">
        <div class="p-5 text-center">
          <h3 class="text-xl font-semibold mb-1">Vans Old Skool</h3>
          <p class="text-yellow-500 mb-2">⭐⭐⭐⭐☆</p>
          <p class="text-gray-600 mb-3">Rp 670.000</p>
          <form method="POST" action="order.php">
            <input type="hidden" name="product_name" value="Vans Old Skool">
            <input type="hidden" name="total_price" value="670000">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
              Pesan Sekarang
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
