<?php include 'koneksi.php'; ?>

<?php
$id = $_GET['id']; // ambil id ulasan dari URL

$sql = $koneksi->query("DELETE FROM ulasan WHERE id_ulasan='$id'");

if ($sql) {
    echo "<script>alert('Ulasan berhasil dihapus'); window.location='tampil-ulasan-admin.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus ulasan'); window.location='tampil-ulasan-admin.php';</script>";
}
?>