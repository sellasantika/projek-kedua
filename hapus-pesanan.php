<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM pesanan WHERE id = $id";

    if ($koneksi->query($sql)) {
        header("Location: tampil-pesanan.php?status=deleted");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>
                ❌ Error: " . $koneksi->error . "
              </div>";
    }
} else {
    echo "<div class='alert alert-warning text-center'>
            ⚠️ ID pesanan tidak ditemukan!
          </div>";
}
?>