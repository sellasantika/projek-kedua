<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $produk   = $koneksi->real_escape_string($_POST['produk']);
    $nama     = $koneksi->real_escape_string($_POST['nama']);
    $telepon  = $koneksi->real_escape_string($_POST['telepon']);
    $alamat   = $koneksi->real_escape_string($_POST['alamat']);
    $jumlah   = (int) $_POST['jumlah'];

    $sql = "INSERT INTO pesanan (produk, nama, telepon, alamat, jumlah) 
            VALUES ('$produk', '$nama', '$telepon', '$alamat', '$jumlah')";

    if ($koneksi->query($sql)) {
        echo "<div class='alert alert-success text-center'>
                ✅ Pesanan berhasil disimpan!
              </div>";
        echo "<div class='text-center'><a href='pemesanan.php' class='btn btn-primary'>Lihat Pesanan</a></div>";
    } else {
        echo "<div class='alert alert-danger text-center'>
                ❌ Error: " . $koneksi->error . "
              </div>";
    
}
}$koneksi->close();
?>