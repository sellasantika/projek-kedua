<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Promo - ELL PRABOTAN</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <style>
      body {
        padding-top: 70px;
      }
      .promo-section {
        margin-top: 30px;
        margin-bottom: 50px;
      }
      .promo-item {
        margin-bottom: 30px;
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 5px;
        background: #f9f9f9;
        text-align: center;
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
<li class="active">
  <a href="promo.php"><span class="glyphicon glyphicon-tag"></span> Promo</a>
</li>
<li>
  <a href="pemesanan.php"><span class="glyphicon glyphicon-shopping-cart"></span> Pesan</a>
</li>
<li>
  <a href="login-admin.php"><span class="glyphicon glyphicon-lock"></span> Admin</a>
</li><li>
  <a href="tampil-ulasan.php"><span class="glyphicon glyphicon-comment"></span> Ulasan</a>
</li>
        </ul>
      </div>
    </nav>

    <!-- Promo -->
    <div class="container promo-section">
      <h2 class="text-center">
        <span class="glyphicon glyphicon-gift"></span> Promo Spesial
      </h2>
      <p class="text-center">
        Jangan lewatkan promo menarik dari ELL PRABOTAN!
      </p>

      <div class="row">
        <div class="col-md-4">
          <div class="promo-item">
            <h4>Diskon 20% Meja Makan Kayu</h4>
            <img src="images/meja.jpg" width="200" height="200" />
            <p>Perabot elegan dan kuat, kini lebih hemat!</p>
            <a
              class="btn btn-danger btn-xs"
              href="pemesanan.html?produk=Diskon 20% Meja Makan Kayu"
              >BELI SEKARANG</a
            >
          </div>
        </div>

        <div class="col-md-4">
          <div class="promo-item">
            <h4>Gratis Ongkir Sofa Minimalis</h4>
            <img src="images/SOFA.jfif" width="200" height="200" />
            <p>Gratis ongkir kedalam kota medan.</p>
            <a
              class="btn btn-danger btn-xs"
              href="pemesanan.php?produk=Gratis Ongkir Sofa Minimalis"
              >BELI SEKARANG</a
            >
          </div>
        </div>

        <div class="col-md-4">
          <div class="promo-item">
            <h4>Rak Serbaguna - Beli 2 Gratis 1</h4>
            <img src="images/RAK SERBA GUNA.webp" width="200" height="200" />
            <p>Tata rumah lebih rapi, promo spesial beli 2 gratis 1!</p>
            <a
              class="btn btn-danger btn-xs"
              href="pemesanan.html?produk=Rak Serbaguna - Beli 2 Gratis 1"
              >BELI SEKARANG</a
            >
          </div>
        </div>
      </div>
    </div>

    <?php include 'koneksi.php'; ?>

<div class="container mt-4">
    <br><br><br>
    <center><h1>Daftar Diskon Perabotan</h1></center>

    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Diskon (%)</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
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
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

    <!-- Footer -->
    <footer class="text-center">
      <p>&copy; 2025 TokoPerabot.ID - Semua Hak Dilindungi</p>
    </footer>

    <script src="bootstrap/js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>
