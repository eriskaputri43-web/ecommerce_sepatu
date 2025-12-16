<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $password);


  if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
  } else {
    $error = "Email sudah digunakan!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Akun - E-Sepatu</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <div class="bg-white p-10 rounded-2xl shadow-lg w-96">
    <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">Buat Akun Baru</h1>

    <?php if(isset($error)): ?>
      <p class="text-red-500 text-center mb-4"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
      <label class="block mb-2 text-sm font-medium">Nama Lengkap</label>
      <input type="text" name="name" required class="w-full border rounded-lg p-2 mb-4 focus:ring-2 focus:ring-blue-400 outline-none">

      <label class="block mb-2 text-sm font-medium">Email</label>
      <input type="email" name="email" required class="w-full border rounded-lg p-2 mb-4 focus:ring-2 focus:ring-blue-400 outline-none">

      <label class="block mb-2 text-sm font-medium">Password</label>
      <input type="password" name="password" required class="w-full border rounded-lg p-2 mb-6 focus:ring-2 focus:ring-blue-400 outline-none">

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
        Daftar
      </button>
    </form>

    <p class="text-sm text-center mt-4 text-gray-600">
      Sudah punya akun? 
      <a href="login.php" class="text-blue-600 hover:underline">Login</a>
    </p>
  </div>
</body>
</html>
