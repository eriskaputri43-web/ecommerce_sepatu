<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['username'];
      header("Location: catalog.php");
      exit;
    } else {
      $error = "Password salah!";
    }
  } else {
    $error = "Email tidak ditemukan!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - E-Sepatu</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <div class="bg-white p-10 rounded-2xl shadow-lg w-96">
    <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">Login ke E-Sepatu</h1>

    <?php if(isset($error)): ?>
      <p class="text-red-500 text-center mb-4"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
      <label class="block mb-2 text-sm font-medium">Email</label>
      <input type="email" name="email" required class="w-full border rounded-lg p-2 mb-4 focus:ring-2 focus:ring-blue-400 outline-none">

      <label class="block mb-2 text-sm font-medium">Password</label>
      <input type="password" name="password" required class="w-full border rounded-lg p-2 mb-6 focus:ring-2 focus:ring-blue-400 outline-none">

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
        Masuk
      </button>
    </form>

    <p class="text-sm text-center mt-4 text-gray-600">
      Belum punya akun? 
      <a href="register.php" class="text-blue-600 hover:underline">Daftar Sekarang</a>
    </p>
  </div>
</body>
</html>
