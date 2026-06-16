<?php
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = $_POST['nama'];
    $npm      = $_POST['npm'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = md5($_POST['password']);

    // Signup hanya untuk mahasiswa
    $role = "mahasiswa";

    $query = "INSERT INTO users (nama, username, email, password, role, status) 
          VALUES ('$nama','$username','$email','$password','$role','aktif')";
if (mysqli_query($conn, $query)) {
    $user_id = mysqli_insert_id($conn);

    // NPM jadi primary key mahasiswa
    mysqli_query($conn, "INSERT INTO mahasiswa (npm, user_id, jurusan) 
                         VALUES ('$npm','$user_id','')");

    session_start();
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role']    = "mahasiswa";

    header("Location: mahasiswa/dashboard.php");
    exit();
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Signup</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">
  <div class="auth-container">
    <h2>Signup Mahasiswa</h2>
    <form method="POST">
      <input type="text" name="nama" placeholder="Nama Lengkap" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
      <input type="text" name="npm" placeholder="NPM Mahasiswa" required>
      <button type="submit" class="btn-gradient">Daftar</button>
      <p><a href="login.php">Sudah punya akun? Login</a></p>
    </form>
  </div>
</body>
</html>