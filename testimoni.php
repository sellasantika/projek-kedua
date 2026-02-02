<?php
include 'koneksi.php';

// Cek apakah data formulir telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari formulir (melakukan sanitasi input adalah PENTING!)
    // Untuk contoh ini, kita asumsikan ID pengguna dan produk sudah diketahui/didapatkan dari sesi/URL.
    $id_produk = $koneksi->real_escape_string($_POST['id_produk']);
    $id_pengguna = 1; // Ganti dengan ID pengguna dari sesi login yang sebenarnya
    $rating = $koneksi->real_escape_string($_POST['rating']);
    $komentar = $koneksi->real_escape_string($_POST['komentar']);
    
    // Validasi sederhana
    if (empty($id_produk) || empty($rating) || empty($komentar)) {
        die("Semua field (Produk, Rating, Komentar) harus diisi.");
    }

    // Menggunakan Prepared Statements untuk keamanan (mencegah SQL Injection)
    $stmt = $koneksi->prepare("INSERT INTO Ulasan (id_produk, id_pengguna, rating, komentar, tanggal_ulasan, status_ulasan) VALUES (?, ?, ?, ?, NOW(), 'Aktif')");
    
    // Bind parameter: i=integer, s=string
    $stmt->bind_param("iiss", $id_produk, $id_pengguna, $rating, $komentar);
    
    // Eksekusi statement
    if ($stmt->execute()) {
        $pesan = "Ulasan berhasil ditambahkan!";
    } else {
        $pesan = "Error: " . $stmt->error;
    }

    $stmt->close(); // Tutup statement

} else {
    $pesan = "Akses tidak valid.";
}
$koneksi->close();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ulasan</title>
</head>
<body>
    <h2>Hasil Penambahan Ulasan</h2>
    <p><?php echo $pesan; ?></p>
    <p><a href="produk.php">Kembali ke Katalog</a></p>

    <h3>Contoh Formulir Ulasan</h3>
    <form action="tambah_ulasan.php" method="POST">
        <input type="hidden" name="id_produk" value="1"> <label for="rating">Rating (1-5):</label>
        <input type="number" name="rating" min="1" max="5" required><br><br>
        <label for="komentar">Komentar:</label>
        <textarea name="komentar" required></textarea><br><br>
        <button type="submit">Kirim Ulasan</button>
    </form>
</body>
</html>