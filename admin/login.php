<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === 'admin_DIY' && $password === 'luthfanahmadqiwam') {

        $_SESSION['admin'] = true;
        $_SESSION['role']  = 'admin';

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email atau password salah";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

<form method="post" class="bg-white p-6 rounded shadow w-80">
  <h2 class="text-xl font-bold mb-4">Admin Login</h2>
  <input name="email" placeholder="Username"
         class="w-full border p-2 mb-3">
  <input type="password" name="password" placeholder="Password"
         class="w-full border p-2 mb-3">
  <button class="w-full bg-blue-600 text-white py-2 rounded">
    Login
  </button>
</form>

</body>
</html>
