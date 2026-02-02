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

  <?php
  $id = $_GET['id'];
  $sql = $koneksi->query("SELECT * FROM ulasan WHERE id_ulasan='$id'");
  $data = $sql->fetch_assoc();
  ?>

  <div class="container mt-4">
      <br><br><br>
      <center><h1>Edit Ulasan</h1></center>

      <form action="" method="POST">
          <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
          </div>
          <div class="form-group">
              <label>Komentar</label>
              <textarea name="komentar" class="form-control" required><?= $data['komentar']; ?></textarea>
          </div>
          <div class="form-group">
              <label>Rating (1-5)</label>
              <input type="number" name="rating" min="1" max="5" class="form-control" value="<?= $data['rating']; ?>" required>
          </div>
          <div class="form-group">
              <label>Tanggal</label>
              <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>
          </div>

          <button type="submit" name="update" class="btn btn-success">Update</button>
          <a href="tampil-ulasan-admin.php" class="btn btn-secondary">Kembali</a>
      </form>
  </div>

  <?php
  if (isset($_POST['update'])) {
      $nama     = $_POST['nama'];
      $komentar = $_POST['komentar'];
      $rating   = $_POST['rating'];
      $tanggal  = $_POST['tanggal'];

      $sql = $koneksi->query("UPDATE ulasan 
                              SET nama='$nama', komentar='$komentar', rating='$rating', tanggal='$tanggal' 
                              WHERE id_ulasan='$id'");

      if ($sql) {
          echo "<script>alert('Ulasan berhasil diupdate'); window.location='tampil-ulasan-admin.php';</script>";
      } else {
          echo "<script>alert('Gagal update ulasan');</script>";
      }
  }
  ?>

  <!-- Footer -->
  <footer class="text-center">
    <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
  </footer>

  <script src="bootstrap/js/jquery.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>