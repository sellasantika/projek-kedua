<!DOCTYPE html>
<html>
  <head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ELL PRABOTAN</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
		<link href="bootstrap/css/styles.css" rel="stylesheet">
		<style>
      body {
        padding-top: 60px; 

      }

       * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            min-height: 50vh;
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
<li>
  <a href="barang.php"><span class="glyphicon glyphicon-shopping-cart"></span> Perabotan</a>
</li>
<li class="active">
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
		

     <!-- Awal Page -->
		<div class="container">
		<!-- Awal baris -->
		<div class="row">
			<div class="col-md-12"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-list"></span>Pesanan  ELL PRABOTAN</h2>
				
						<table class="table table-hover">
							<tr>
								<td>Nama Lengkap
								<input type="text" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
								</td>
							</tr>
							<tr>
								<td>No hp
								<input type="number" name="number" class="form-control input-md" placeholder="Isikan nomor hp aktif anda" required>
								</td>
							</tr>
							
						<td>
				           <label for="email">email</label>
				           <input type="mail" class="form-control" name="nama" placeholder="isikan email"require>
				           </td>

				           <tr>
								<td>alamat
								<textarea name="alamat " class="form-control input-md" required> </textarea>
								</td>

							</tr>


				      
							<tr>
								<td>Pesan
								<textarea name="nama" class="form-control input-md" required> </textarea>
								</td>

							</tr>

						

							<tr>
								<td>
								<input type="submit" value="Kirim" class="btn btn-lg btn-success"> <input type="reset" value="Batal" class="btn btn-lg btn-danger">
								</td>
							</tr>
						</table>
					</form>
				</div>
      </div>
			</div>
  </body>
  </html>