<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login-admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="bootstrap/css/styles.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Selamat datang, <?= $_SESSION['admin']; ?>!</h2>
    <a href="tampil-diskon-admin.php" class="btn btn-info">Kelola Diskon</a>
    <a href="tampil-ulasan-admin.php" class="btn btn-info">Kelola Ulasan</a>
    <a href="tampil-pesanan.php" class="btn btn-info">Kelola pesanan</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
     
</div>
</body>
</html>