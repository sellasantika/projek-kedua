<?php
include 'koneksi.php'; // Hubungkan ke database

// 1. Query untuk mengambil semua produk
// Menggunakan JOIN untuk mendapatkan nama kategori dan subquery untuk rata-rata rating
$sql = "
    SELECT 
        p.*, 
        k.nama_kategori,
        (SELECT AVG(rating) FROM Ulasan u WHERE u.id_produk = p.id_produk) AS rata_rating
    FROM 
        Produk p
    JOIN 
        Kategori k ON p.id_kategori = k.id_kategori
    ORDER BY 
        p.nama_produk ASC";

$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Produk - Ell Prabotan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .produk-list { display: flex; flex-wrap: wrap; gap: 20px; }
        .produk-card { border: 1px solid #ccc; padding: 15px; width: 300px; }
        .harga { font-weight: bold; color: green; }
    </style>
</head>
<body>

    <h1>Katalog Produk Kami</h1>
    <p>Tampilkan filter produk di sini (misal: berdasarkan Kategori, Harga).</p>
    
    <div class="produk-list">

        <?php
        if ($result->num_rows > 0) {
            // Loop melalui setiap baris data produk
            while($row = $result->fetch_assoc()) {
                // Format harga
                $harga_format = number_format($row['harga'], 0, ',', '.');
                
                // Tampilkan rating (jika ada)
                $rating = $row['rata_rating'] ? round($row['rata_rating'], 1) : 'Belum ada rating';
                
                // Tampilkan card produk
                echo "<div class='produk-card'>";
                echo "    <img src='{$row['link_gambar_utama']}' alt='{$row['nama_produk']}' style='width:100%; height:200px; object-fit: cover;'>";
                echo "    <h3>{$row['nama_produk']}</h3>";
                echo "    <p>Kategori: {$row['nama_kategori']}</p>";
                echo "    <p>{$row['deskripsi']}</p>";
                echo "    <p>Rating: **{$rating}** / 5</p>";
                echo "    <p class='harga'>Rp {$harga_format}</p>";
                echo "    <a href='detail_produk.php?id={$row['id_produk']}' style='background: #007bff; color: white; padding: 10px; text-decoration: none; display: block; text-align: center;'>Lihat Detail & Beli</a>";
                echo "</div>";
            }
        } else {
            echo "0 produk ditemukan.";
        }
        ?>

    </div>

</body>
</html>

<?php
$koneksi->close(); // Tutup koneksi database
?>
