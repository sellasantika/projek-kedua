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
    <!-- Navbar -->
    <nav class="navbar navbar-default navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="#">ELL PRABOTAN</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
         <li class="active">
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
<li>
  <a href="tampil-ulasan.php"><span class="glyphicon glyphicon-comment"></span> Ulasan</a>
</li>
        </ul>
      </div>
    </nav>

    <!-- Carousel -->
    <div id="carousel" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <div class="item active">
          <img src="images/perabotan-rumah-tangga.jpg" />
          <div class="carousel-caption">
            <b>
              <h2 style="color: rgb(76, 75, 127)">
                <strong>ELL PRABOT</strong>
              </h2>
              <h4 style="color: rgb(76, 75, 127)">DISKON BESAR BESARAN</h4>
            </b>
          </div>
        </div>
      </div>
    </div>

    <!-- Produk Unggulan -->
    <div class="container produk-panel">
      <div class="panel-body">
        <h2 class="text-muted">
          <span class="glyphicon glyphicon-star"></span> PRODUK UNGGULAN
        </h2>
        <p>Produk pilihan terbaik untuk kebutuhan rumah Anda.</p>
        <div class="row">
          <div class="col-md-4 text-center">
            <h3>Meja Makan Kayu</h3>
            <img
              src="images/meja.jpg"
              width="200"
              height="200"
              class="img-thumbnail img-responsive"
            />
            <p><strong>Set meja makan alamai kayu trembensi ini menggunakan bahan baku kayu termbesi utuh (suar wood)
                dan di tambah dengan kontruksi/purus <br/> 
                panjang:3cm<br/>
                lebar:1,5cm<br/>
                tinggi:1cm<br/>.</strong></p>
            <p><span class="btn btn-primary btn-xs">Mulai 2,5 Juta</span></p>
            <a
              class="btn btn-danger btn-xs"
              href="pemesanan.php?produk=Meja Makan Kayu"
              >BELI SEKARANG</a
            >
          </div>

          <div class="col-md-4 text-center">
            <h3>Rak Serbaguna</h3>
            <img
              src="images/RAK SERBA GUNA.webp"
              width="200"
              height="200"
              class="img-thumbnail img-responsive"
            />
            <p>
              <strong>Rak plastik yang memiliki tampilan minimalis dan kontempror yang mudah berpaduan dengan berbagai gaya interior.
              </br>Terbuat dari plastik yang kuat dan tahan lama, ideal untuk penggunaan sehari-hari.</strong>
            </p>
            <p><span class="btn btn-primary btn-xs">Mulai Rp300.000</span></p>
            <a
              class="btn btn-danger btn-xs"
              href="pemesanan.php?produk=Rak Serbaguna"
              >BELI SEKARANG</a
            >
          </div>

          <div class="col-md-4 text-center">
            <h3>Sofa Minimalis</h3>
            <img
              src="images/SOFA.jfif"
              width="200"
              height="200"
              class="img-thumbnail img-responsive"
            />
            <p>
              <strong>Sofa ini memiliki desain yang bersih dan ramping, cocok untuk estetika kontempror.</br>
                Sfa ini terbuat dari bahan berkualitas tinggi, seperti kain atau kulit sintestis berkuliatas tinggi,</br>
                serta konstruksi yang kokoh,seringkali menggunakan kayu solid.</br>
                sofa ini memiliki warna gelap yang netral,seperti abu-abu,atau hitam,yang mudah  di padukan dengan 
                berbagai skema warna interior.</strong>
            </p>
            <p><span class="btn btn-primary btn-xs">Mulai 2 Juta</span></p>
            <a
              class="btn btn-danger btn-xs"
              href="pemesanan.php?produk=Sofa Minimalis"
              >BELI SEKARANG</a
            >
          </div>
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
