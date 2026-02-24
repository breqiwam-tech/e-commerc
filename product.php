<?php
include "config/database.php";
$id = $_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT * FROM products WHERE id=$id"
));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?= $p['name'] ?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
  <img src="images/<?= $p['image_url'] ?? 'default.jpg' ?>" class="w-full h-64 object-cover rounded">
  <h1 class="text-2xl font-bold mt-4"><?= $p['name'] ?></h1>
  <p class="text-gray-600"><?= $p['description'] ?></p>
  <p class="text-green-600 font-bold text-xl mt-2">
    Rp <?= number_format($p['price']) ?>
  </p>
  <p class="mt-2">Stok: <?= $p['stock'] ?></p>
</div>

</body>
</html>
