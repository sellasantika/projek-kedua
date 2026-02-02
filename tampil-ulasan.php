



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
     <nav class="navbar navbar-default navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="index.html">ELL PRABOTAN</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
        <li >
  <a href="index.php"><span class="glyphicon glyphicon-home"></span> Beranda</a>
</li>
<li>
  <a href="about.php"><span class="glyphicon glyphicon-info-sign"></span> About</a>
</li>
<li>
  <a href="barang.php"><span class="glyphicon glyphicon-shopping-cart"></span> Perabotan</a>
</li>
<li>
  <a href="kontak.php"><span class="glyphicon glyphicon-earphone"></span> Kontak</a>
</li>
<li>
  <a href="promo.php"><span class="glyphicon glyphicon-tag"></span> Promo</a>
</li>
<li>
  <a href="pemesanan.php"><span class="glyphicon glyphicon-shopping-cart"></span> Pesan</a>
</li>
<li>
  <a href="login-admin.php"><span class="glyphicon glyphicon-lock"></span> Admin</a>
</li>
<li class="active">
  <a href="tampil-ulasan.php"><span class="glyphicon glyphicon-comment"></span> Ulasan</a>
</li>
        </ul>
      </div>
    </nav>

<?php include 'koneksi.php'; ?>

<div class="container mt-4">
    <br><br><br>
    <center><h1>Ulasan Pelanggan</h1></center>

    <!-- Form tambah ulasan oleh user -->
    <div class="card p-3 mb-4">
        <h3>Tulis Ulasan Anda</h3>
        <form action="" method="POST">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Komentar</label>
                <textarea name="komentar" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label>Rating (1-5)</label>
                <input type="number" name="rating" min="1" max="5" class="form-control" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">Kirim Ulasan</button>
        </form>
    </div>

    <?php
    if (isset($_POST['simpan'])) {
        $nama     = $_POST['nama'];
        $komentar = $_POST['komentar'];
        $rating   = $_POST['rating'];
        $tanggal  = date('Y-m-d');

        $sql = $koneksi->query("INSERT INTO ulasan (nama, komentar, rating, tanggal) 
                                VALUES ('$nama', '$komentar', '$rating', '$tanggal')");

        if ($sql) {
            echo "<script>alert('Terima kasih atas ulasan Anda!'); window.location='tampil-ulasan.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan ulasan');</script>";
        }
    }
    ?>

    <!-- Tabel daftar ulasan -->
    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Komentar</th>
            <th>Rating</th>
            <th>Tanggal</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $sql = $koneksi->query("SELECT * FROM ulasan ORDER BY id_ulasan DESC");
        while ($row = $sql->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $row['id_ulasan']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['komentar']; ?></td>
            <td><?= str_repeat("⭐", $row['rating']); ?> (<?= $row['rating']; ?>/5)</td>
            <td><?= $row['tanggal']; ?></td>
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
