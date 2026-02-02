<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kontak - ELL PRABOTAN</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <style>
      body {
        padding-top: 70px;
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
          <li class="active">
  <a href="index"><span class="glyphicon glyphicon-home"></span> Beranda</a>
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
        </ul>
      </div>
    </nav>

    <!-- Kontak -->
    <div class="container contact-section">
      <h2 class="text-center">
        <span class="glyphicon glyphicon-phone-alt"></span> Hubungi Kami
      </h2>
      <p class="text-center">
        Silakan hubungi kami jika ada pertanyaan atau pemesanan.
      </p>

      <div class="row">
        <div class="col-md-6">
          <h4>Informasi Kontak</h4>
          <p><strong>Alamat:</strong> Jl. Perabotan No. 123, Medan</p>
          <p><strong>Telepon:</strong> 0812-3456-7890</p>
          <p><strong>Email:</strong> ellprabotan@gmail.com</p>
        </div>

        <div class="col-md-6">
          <h4>Kirim Pesan</h4>
          <form action="terimakasih.php" method="get">
            <div class="form-group">
              <label for="nama">Nama:</label>
              <input
                type="text"
                class="form-control"
                id="nama"
                name="nama"
                placeholder="Masukkan nama Anda"
                required
              />
            </div>
            <div class="form-group">
              <label for="email">Email:</label>
              <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                placeholder="Masukkan email Anda"
                required
              />
            </div>
            <div class="form-group">
              <label for="pesan">Pesan:</label>
              <textarea
                class="form-control"
                id="pesan"
                name="pesan"
                rows="3"
                placeholder="Tulis pesan Anda..."
                required
              ></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
          </form>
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
