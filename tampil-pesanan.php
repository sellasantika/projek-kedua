<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesanan</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2 class="text-center">Daftar Pesanan</h2>
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $koneksi->query("SELECT * FROM pesanan ORDER BY id DESC");
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['produk']."</td>
                        <td>".$row['nama']."</td>
                        <td>".$row['telepon']."</td>
                        <td>".$row['alamat']."</td>
                        <td>".$row['jumlah']."</td>
                        <td>".$row['tanggal']."</td>
                        <td>
                            <a href='hapus-pesanan.php?id=".$row['id']."' 
                               class='btn btn-danger btn-sm'
                               onclick=\"return confirm('Yakin ingin menghapus pesanan ini?');\">
                               <span class='glyphicon glyphicon-trash'></span> Hapus
                            </a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<center><a href="dashboard.php" class="btn btn-info">Kembali</a></center>
    <!-- Footer -->
    <footer class="text-center">
      <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
    </footer>

</body>
</html>