<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sela"; // ganti sesuai nama database kamu

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}   
?>