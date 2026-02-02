

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Toko Perabotan Rumah Tangga</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <style>
      body {
        padding-top: 70px;
      }

      #carousel img {
        height: 500px;
        width: 100%;
      }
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
    <center><h1>Data Ulasan (Admin)</h1></center>

    <div class="text-right mb-3">
        <a href="tambah-ulasan.php" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Tambah Ulasan
        </a>
    </div>

    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Komentar</th>
            <th>Rating</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $sql = $koneksi->query("SELECT * FROM ulasan ORDER BY id_ulasan ASC");
        while ($row = $sql->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $row['id_ulasan']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['komentar']; ?></td>
            <td><?= $row['rating']; ?>/5</td>
            <td><?= $row['tanggal']; ?></td>
            <td>
                <a href="edit-ulasan.php?id=<?= $row['id_ulasan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus-ulasan.php?id=<?= $row['id_ulasan']; ?>" 
                   onclick="return confirm('Yakin hapus ulasan ini?')" 
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
    <center><a href="dashboard.php" class="btn btn-info">Kembali</a></center>
</div>

    <!-- Footer -->
    <footer class="text-center">
      <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
    </footer>

    <script src="bootstrap/js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>
