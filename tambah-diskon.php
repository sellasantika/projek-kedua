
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
    <center><h1>Tambah Diskon Perabotan</h1></center>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Diskon (%)</label>
            <input type="number" name="persen" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" required>
        </div>

        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="tampil-diskon-admin.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php
if (isset($_POST['simpan'])) {
    $nama_barang   = $_POST['nama_barang'];
    $persen        = $_POST['persen'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];

    $sql = $koneksi->query("INSERT INTO diskon_perabotan (nama_barang, persen, tanggal_mulai, tanggal_selesai) 
                            VALUES ('$nama_barang', '$persen', '$tanggal_mulai', '$tanggal_selesai')");

    if ($sql) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='tampil-diskon-admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>


    <footer class="text-center">
      <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
    </footer>

    <script src="bootstrap/js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>
