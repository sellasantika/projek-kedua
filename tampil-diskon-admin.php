



<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Toko Perabotan Rumah Tangga</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <style>
  footer {
        margin-top: 40px;
        padding: 20px 0;
        background: #12b52a;
        text-align: center;
      }
    </style>
  </head>
  <body>
  
<?php include 'koneksi.php'; ?>

<div class="container mt-4">
    <br><br><br>
    <center><h1>Data Diskon Perabotan (Admin)</h1></center>

    <div class="text-right mb-3">
        <a href="tambah-diskon.php" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Tambah Diskon
        </a>
    </div>

    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Diskon (%)</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $sql = $koneksi->query("SELECT * FROM diskon_perabotan ORDER BY id_diskon ASC");
        while ($row = $sql->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $row['id_diskon']; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['persen']; ?>%</td>
            <td><?= $row['tanggal_mulai']; ?></td>
            <td><?= $row['tanggal_selesai']; ?></td>
            <td>
                <a href="edit-diskon.php?id=<?= $row['id_diskon']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus-diskon.php?id=<?= $row['id_diskon']; ?>" 
                   onclick="return confirm('Yakin hapus data ini?')" 
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<center><a href="dashboard.php" class="btn btn-info">Kembali</a></center>
    <!-- Footer -->
    <footer class="text-center">
      <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
    </footer>

    <script src="bootstrap/js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>
