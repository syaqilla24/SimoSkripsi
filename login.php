<?php
session_start();
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role     = $_POST['role'];

    $query = "SELECT * FROM users 
              WHERE username='$username' 
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // cek role
        if ($user['role'] == $role) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];

            if ($role == 'mahasiswa') {

                header("Location: mahasiswa/dashboard.php");
                exit();

            } elseif ($role == 'dosen') {

                header("Location: dosen/dashboard.php");
                exit();

            } elseif ($role == 'admin') {

                header("Location: admin/dashboard.php");
                exit();
            }

        } else {

            echo "<script>alert('Role akun tidak sesuai!');</script>";
        }

    } else {

        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<div class="login-logo">

<img src="assets/images/logo-monitoring skripsi.png">

<h1>Sistem Monitoring Skripsi</h1>

<p class="login-subtitle">
Monitoring Progress Skripsi Mahasiswa
</p>

</div>

<div class="auth-container">

    <h2>Login</h2>

    <form method="POST">

        <input type="text" 
               name="username" 
               placeholder="Username / NPM" 
               required>

        <input type="password"
               id="password"
               name="password"
               placeholder="Password"
               required>

               <div class="show-password">
                <input type="checkbox"
                id="showpass"
                onclick="togglePassword()">
                
                <label for="showpass">
                    Tampilkan Password
                </label>
            </div>

        <select name="role" required>
            <option value="mahasiswa">Mahasiswa</option>
            <option value="dosen">Dosen</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit" class="btn-gradient">
            Login
        </button>

        <p>
            <a href="signup.php">
                Belum punya akun? Signup
            </a>
        </p>

    </form>

</div>

<script>

    function togglePassword(){

    let x =
    document.getElementById("password");

    if(x.type==="password"){

    x.type="text";

    }else{

    x.type="password";

    }

    }

</script>

</body>
</html>