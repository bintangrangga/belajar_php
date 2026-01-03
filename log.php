<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$username'");

  if(mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama'] = $user['nama_lengkap'];

    header("Location: beranda.php");

  } else {
    echo "Username atau password salah!";
  }

}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Login</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="wrapper">
      <form method="POST">
        <h1>Login</h1>

        <div class="input-box">
          <input type="text" name="username" placeholder="Username" required />
        </div>

        <div class="input-box">
          <input type="password" name="password" placeholder="Password" required />
        </div>

        <button class="btn" name="login">Login</button>

        <div class="register-link">
          <p>Belum punya akun? <a href="reg.php">Regis</a></p>
        </div>
      </form>
    </div>
  </body>
</html>
