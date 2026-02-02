<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Form Pemesanan - ELL PRABOTAN</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 70px; }
        footer { background: #12b52a; padding: 20px 0; text-align: center; margin-top: 50px; }
    </style>
</head>
<body>
     <nav class="navbar navbar-default navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="#">ELL PRABOTAN</a>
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
<li class="active">
  <a href="pemesanan.php"><span class="glyphicon glyphicon-shopping-cart"></span> Pesan</a>
</li>
<li>
  <a href="login-admin.php"><span class="glyphicon glyphicon-lock"></span> Admin</a>
</li>
<li>
  <a href="tampil-ulasan.php"><span class="glyphicon glyphicon-comment"></span> Ulasan</a>
</li>
        </ul>
      </div>
    </nav>

<div class="container">
    <h2 class="text-center">
        <span class="glyphicon glyphicon-shopping-cart"></span> Form Pemesanan
    </h2>
    <p class="text-center">Silakan isi data lengkap untuk melakukan pemesanan.</p>

    <!-- Form sesuai database pesanan -->
    <form action="simpan-pesanan.php" method="post">
        <!-- Produk dibuat dropdown -->
        <div class="form-group">
            <label>Produk</label>
            <select name="produk" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                <option value="Meja Makan Kayu - Rp 2.500.000">Meja Makan Kayu - Rp 2.500.000</option>
                <option value="Sofa Minimalis - Rp 2.000.000">Sofa Minimalis - Rp 2.000.000</option>
                <option value="Rak Serbaguna - Rp 300.000">Rak Serbaguna - Rp 300.000</option>
                <option value="Lemari Pakaian Modern - Rp 3.500.000">Lemari Pakaian Modern - Rp 3.500.000</option>
                <option value="Meja Belajar Minimalis - Rp 750.000">Meja Belajar Minimalis - Rp 750.000</option>
                <option value="Kursi Tamu Jati - Rp 1.800.000">Kursi Tamu Jati - Rp 1.800.000</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" name="nama" required>
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" class="form-control" name="telepon" required>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea class="form-control" name="alamat" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" class="form-control" name="jumlah" required>
        </div>
        <button type="submit" class="btn btn-success btn-block">Simpan Pesanan</button>
    </form>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
</footer>
</body>
</html>