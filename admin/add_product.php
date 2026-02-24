<?php
session_start();
include "../config/database.php";

/* =====================
   PROTEKSI ADMIN
===================== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak");
}

/* =====================
   SIMPAN DATA
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = $_POST['name'];
    $desc       = $_POST['description'];
    $price      = $_POST['price'];
    $category   = $_POST['category'];
    $stock      = $_POST['stock'];
    $image_url  = $_POST['image_url'];

    mysqli_query($conn, "INSERT INTO products
        (name, description, price, category, image_url, stock)
        VALUES
        ('$name','$desc','$price','$category','$image_url','$stock')");

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- WRAPPER -->
<div class="max-w-3xl mx-auto p-6">

    <!-- HEADER -->
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">➕ Tambah Produk</h1>

        <a href="products.php"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali
        </a>
    </div>

    <!-- FORM -->
    <form method="POST"
          class="bg-white rounded-2xl shadow-lg p-8 space-y-6">

        <!-- NAMA -->
        <div>
            <label class="block font-semibold mb-1">Nama Produk</label>
            <input name="name" required
                   class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">
        </div>


        <div>
            <label class="block font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"></textarea>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">Harga</label>
                <input name="price" type="number" required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-1">Stok</label>
                <input name="stock" type="number" required
                       class="w-full border rounded-lg p-3">
            </div>
        </div>

 
        <div>
            <label class="block font-semibold mb-1">Kategori</label>
            <input name="category" required
                   class="w-full border rounded-lg p-3">
        </div>

        <!-- use url -->
        <div>
            <label class="block font-semibold mb-1">URL Gambar Produk</label>
            <input name="image_url" type="url"
                   placeholder="https://example.com/produk.jpg"
                   class="w-full border rounded-lg p-3">
            <p class="text-sm text-gray-500 mt-1">
                Gunakan link gambar (jpg / png)
            </p>
        </div>

        <!-- tombol -->
        <div class="flex justify-end gap-3">
            <a href="products.php"
               class="px-4 py-2 rounded-lg border hover:bg-gray-100">
                Batal
            </a>

            <button
                class="bg-green-600 text-white px-6 py-2 rounded-lg
                       hover:bg-green-700 transition">
                Simpan Produk
            </button>
        </div>

    </form>
</div>

</body>
</html>
