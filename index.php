<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>E-Sepatu | Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
  <nav class="bg-blue-600 text-white p-4 flex justify-between">
    <h1 class="font-bold text-xl">E-Sepatu</h1>
    <div>
      <?php if(isset($_SESSION['username'])): ?>
        <span>Hai, <?= $_SESSION['username'] ?>!</span>
        <a href="catalog.php" class="ml-4 hover:underline">Catalog</a>
        <a href="logout.php" class="ml-4 bg-red-500 px-3 py-1 rounded">Logout</a>
      <?php else: ?>
        <a href="login.php" class="hover:underline">Login</a>
        <a href="register.php" class="ml-4 bg-green-500 px-3 py-1 rounded">Register</a>
      <?php endif; ?>
    </div>
  </nav>

  <section class="text-center mt-20">
    <h2 class="text-3xl font-bold">Selamat Datang di E-Sepatu</h2>
    <p class="mt-4 text-gray-600">Temukan sepatu terbaik untuk gaya dan kenyamananmu!</p>
    <a href="catalog.php" class="mt-6 inline-block bg-blue-600 text-white px-6 py-3 rounded-lg shadow-md hover:bg-blue-700">Lihat Produk</a>
  </section>
</body>
</html>
