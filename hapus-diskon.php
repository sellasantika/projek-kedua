<?php include 'koneksi.php'; ?>

<?php
$id = $_GET['id'];
$sql = $koneksi->query("DELETE FROM diskon_perabotan WHERE id_diskon='$id'");

if ($sql) {
    echo "<script>alert('Data berhasil dihapus'); window.location='tampil-diskon-admin.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='tampil-diskon-admin.php';</script>";
}
?>