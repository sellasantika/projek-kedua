<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="bootstrap/css/styles.css" rel="stylesheet">
</head>
<body>
    
<div class="container mt-5">
    <h2>Login Admin</h2>
    <form action="proses-login.php" method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" class="form-control" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</div>
<br>
<center>
<a href="index.php" class="btn btn-secondary">Kembali </a>
</center>
</body>
</html>