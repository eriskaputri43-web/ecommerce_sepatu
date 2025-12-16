<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$product_name = $_POST['product_name'] ?? '';
$price = $_POST['total_price'] ?? 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_order'])) {
    $nama_penerima = $_POST['nama_penerima'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $jumlah = $_POST['jumlah'];
    $product_name = $_POST['product_name'];
    $harga_satuan = $_POST['harga_satuan'];
    $price = $harga_satuan * $jumlah;

    $payload = json_encode([
        "user_id" => $_SESSION['user_id'],
        "nama_penerima" => $nama_penerima,
        "alamat" => $alamat,
        "no_hp" => $no_hp,
        "produk" => $product_name,
        "jumlah" => $jumlah,
        "harga_total" => $price
    ]);

    $order_hash = hash("sha256", $payload);
    $secret_key = "kunci_rahasia";
    $hmac = hash_hmac("sha256", $payload, $secret_key);

    $sql = "INSERT INTO orders 
        (user_id, product_name, total_price, order_hash, hmac_signature, payload, nama_penerima, alamat, no_hp, jumlah)
        VALUES ('{$_SESSION['user_id']}', '$product_name', '$price', '$order_hash', '$hmac', '$payload',
                '$nama_penerima', '$alamat', '$no_hp', '$jumlah')";
    $conn->query($sql);

    $success = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Pesanan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
  <nav class="bg-blue-600 text-white p-4 flex justify-between">
    <h1 class="font-bold text-xl">E-Sepatu</h1>
    <a href="catalog.php" class="hover:underline">Kembali ke Katalog</a>
  </nav>

  <section class="p-10 flex justify-center">
    <div class="bg-white shadow-lg rounded-xl p-6 w-full max-w-md">
      <?php if (!isset($success)): ?>
        <h2 class="text-2xl font-semibold text-center mb-4">Konfirmasi Pesanan</h2>
        <p class="text-gray-600 text-center mb-6">
          Produk: <b><?= htmlspecialchars($product_name) ?></b><br>
          Harga Satuan: Rp <span id="hargaSatuan"><?= number_format($price,0,',','.') ?></span>
        </p>

        <form method="POST" class="space-y-3" id="orderForm">
          <input type="hidden" name="product_name" value="<?= $product_name ?>">
          <input type="hidden" name="harga_satuan" value="<?= $price ?>">

          <input type="text" name="nama_penerima" placeholder="Nama Penerima" class="border p-2 w-full rounded" required>
          <textarea name="alamat" placeholder="Alamat Pengiriman" class="border p-2 w-full rounded" required></textarea>
          <input type="text" name="no_hp" placeholder="Nomor HP" class="border p-2 w-full rounded" required>

          <input type="number" name="jumlah" id="jumlah" placeholder="Jumlah" min="1" value="1" class="border p-2 w-full rounded" required>

          <!-- Total harga otomatis -->
          <div class="bg-gray-100 p-3 rounded text-center">
            <p class="font-semibold">Total Harga: Rp <span id="totalHarga"><?= number_format($price,0,',','.') ?></span></p>
            <input type="hidden" name="total_price" id="total_price_input" value="<?= $price ?>">
          </div>

          <button type="submit" name="submit_order" class="bg-blue-600 text-white w-full py-2 rounded hover:bg-blue-700">Buat Pesanan</button>
        </form>

        <script>
          const jumlahInput = document.getElementById('jumlah');
          const hargaSatuan = <?= $price ?>;
          const totalHargaText = document.getElementById('totalHarga');
          const totalHargaInput = document.getElementById('total_price_input');

          jumlahInput.addEventListener('input', () => {
            const jumlah = jumlahInput.value || 1;
            const total = hargaSatuan * jumlah;
            totalHargaText.textContent = total.toLocaleString('id-ID');
            totalHargaInput.value = total;
          });
        </script>

      <?php else: ?>
        <h2 class="text-2xl font-semibold text-center text-green-600 mb-4">Pesanan Berhasil!</h2>
        <div class="bg-gray-100 p-4 rounded-lg">
          <p><b>Produk:</b> <?= $product_name ?></p>
          <p><b>Jumlah:</b> <?= $jumlah ?></p>
          <p><b>Total Harga:</b> Rp <?= number_format($price,0,',','.') ?></p>
          <p><b>Nama Penerima:</b> <?= $nama_penerima ?></p>
          <p><b>No HP:</b> <?= $no_hp ?></p>
          <p><b>Alamat:</b> <?= $alamat ?></p>
          <hr class="my-3">
          <p><b>Hash:</b> <?= $order_hash ?></p>
          <p><b>HMAC:</b> <?= $hmac ?></p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</body
