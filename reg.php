<?php

include 'koneksi.php';

if(isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,"INSERT INTO user VALUES (NULL,'$nama', '$email', '$username', '$password')");

    header("Location: log.php");

} 
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="wrapper">
      <form method="POST">
        <h1>Registrasi</h1>

        <div class="input-box">
          <input type="text" name="nama" placeholder="Nama Lengkap" required />
        </div>

        <div class="input-box">
          <input type="email" name="email" placeholder="Email" required/>
        </div>

        <div class="input-box">
          <input type="text" name="username" placeholder="Username" required />
        </div>

        <div class="input-box">
          <input type="password" name="password" placeholder="Password" required  />
        </div>

        <button class="btn" name="register">regis</button>

        <div class="login-link">
          <p>Sudah punya akun? <a href="log.php">Login</a></p>
        </div>
      </form>
    </div>
  </body>
</html>
