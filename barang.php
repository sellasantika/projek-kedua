<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Perabotan - ELL PRABOTAN</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <style>
      body {
        padding-top: 70px;
      }
      .perabotan-section {
        margin-top: 30px;
        margin-bottom: 50px;
      }
      footer {
        background: #12b52a;
        padding: 20px 0;
        text-align: center;
        margin-top: 30px;
      }
    </style>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-default navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="index.php">ELL PRABOTAN</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
          <li >
  <a href="index.php"><span class="glyphicon glyphicon-home"></span> Beranda</a>
</li>
<li>
  <a href="about.php"><span class="glyphicon glyphicon-info-sign"></span> About</a>
</li>
<li class="active">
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
<li>
  <a href="tampil-ulasan.php"><span class="glyphicon glyphicon-comment"></span> Ulasan</a>
</li>
        </ul>
      </div>
    </nav>

    <!-- Daftar Perabotan -->
    <div class="container perabotan-section">
      <h2 class="text-center">
        <span class="glyphicon glyphicon-list-alt"></span> Daftar Perabotan
      </h2>
      <p class="text-center">Pilih perabotan berkualitas untuk rumah Anda.</p>

      <div class="row">
        <div class="col-md-4 text-center">
          <h4>Meja Makan Kayu</h4>
          <img
            src="images/meja.jpg"
            class="img-thumbnail img-responsive"
            width="200"
            height="200"
          />
          <p>Meja makan kuat & elegan dari kayu jati.</p>
          <p><strong>Rp 2.500.000</strong></p>
          <a
            class="btn btn-danger btn-xs"
            href="pemesanan.php?produk=Meja Makan Kayu"
            >BELI SEKARANG</a
          >
        </div>

        <div class="col-md-4 text-center">
          <h4>Sofa Minimalis</h4>
          <img
            src="images/SOFA.jfif"
            class="img-thumbnail img-responsive"
            width="200"
            height="200"
          />
          <p>Sofa empuk dan stylish untuk ruang tamu Anda.</p>
          <p><strong>Rp 2.000.000</strong></p>
          <a
            class="btn btn-danger btn-xs"
            href="pemesanan.php?produk=Sofa Minimalis"
            >BELI SEKARANG</a
          >
        </div>

        <div class="col-md-4 text-center">
          <h4>Rak Serbaguna</h4>
          <img
            src="images/RAK SERBA GUNA.webp"
            class="img-thumbnail img-responsive"
            width="200"
            height="200"
          />
          <p>Rak plastik modern, cocok untuk dapur atau kamar mandi.</p>
          <p><strong>Rp 300.000</strong></p>
          <a
            class="btn btn-danger btn-xs"
            href="pemesanan.php?produk=Rak Serbaguna"
            >BELI SEKARANG</a
          >
        </div>
      </div>

      <div class="row" style="margin-top: 30px">
        <div class="col-md-4 text-center">
          <h4>Lemari Pakaian Modern</h4>
          <img
            src="images/lemari.jpg"
            class="img-thumbnail img-responsive"
            width="200"
            height="200"
          />
          <p>Lemari minimalis dengan banyak ruang penyimpanan.</p>
          <p><strong>Rp 3.500.000</strong></p>
          <a
            class="btn btn-danger btn-xs"
            href="pemesanan.php?produk=Lemari Pakaian Modern"
            >BELI SEKARANG</a
          >
        </div>

        <div class="col-md-4 text-center">
          <h4>Meja Belajar Minimalis</h4>
          <img
            src="images/meja belajar.webp"
            class="img-thumbnail img-responsive"
            width="200"
            height="200"
          />
          <p>Meja belajar modern, cocok untuk kamar anak atau kantor.</p>
          <p><strong>Rp 750.000</strong></p>
          <a
            class="btn btn-danger btn-xs"
            href="pemesanan.php?produk=Meja Belajar Minimalis"
            >BELI SEKARANG</a
          >
        </div>

        <div class="col-md-4 text-center">
          <h4>Kursi Tamu Jati</h4>
          <img
            src="images/kursi.jpg"
            class="img-thumbnail img-responsive"
            width="200"
            height="200"
          />
          <p>Kursi tamu klasik dari kayu jati berkualitas.</p>
          <p><strong>Rp 1.800.000</strong></p>
          <a
            class="btn btn-danger btn-xs"
            href="pemesanan.php?produk=Kursi Tamu Jati"
            >BELI SEKARANG</a
          >
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
      <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
    </footer>

    <script src="bootstrap/js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>
