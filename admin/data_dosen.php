<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('admin');
include '../config/database.php';

/* TAMBAH DOSEN */
if(isset($_POST['submit'])){

    $nama      = $_POST['nama'];
    $fakultas  = $_POST['fakultas'];
    $jurusan   = $_POST['jurusan'];
    $username  = $_POST['username'];
    $password  = md5($_POST['password']);

    // cek username
    $cek = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
        alert('Username sudah digunakan!');
        </script>
        ";

    }else{

        mysqli_query($conn,"
        INSERT INTO users
        (nama,username,password,role)
        VALUES
        ('$nama','$username','$password','dosen')
        ");

        $user_id = mysqli_insert_id($conn);

        mysqli_query($conn,"
        INSERT INTO dosen
        (user_id,nama_dosen,nidn,bidang_keahlian,fakultas,jurusan)
        VALUES
        ('$user_id','$nama','$nidn','$bidang_keahlian','$fakultas','$jurusan')
        ");

        echo "
        <script>
        alert('Dosen berhasil ditambahkan!');
        window.location='data_dosen.php';
        </script>
        ";
    }
}

/* TAMPIL DATA DOSEN */

$query = mysqli_query($conn,"
SELECT d.*, u.username
FROM dosen d
LEFT JOIN users u
ON d.user_id = u.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_admin.php'; ?>

<div class="main-content">

<h2>Data Dosen</h2>

<div class="form-container">

<h3>Tambah Dosen</h3>

<form method="POST">

<input type="text"
name="nama"
placeholder="Nama Dosen"
required>

<input type="text"
name="fakultas"
placeholder="Fakultas"
required>

<input type="text"
name="jurusan"
placeholder="Jurusan"
required>

<input type="text"
name="username"
placeholder="Username"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="submit"
class="btn-gradient">

Tambah Dosen

</button>

</form>

</div>

<br>

<div class="table-container">

<table class="data-table">

<thead>
<tr>
<th>No</th>
<th>Nama Dosen</th>
<th>Fakultas</th>
<th>Jurusan</th>
<th>Username</th>
</tr>
</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($query)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama_dosen'] ?></td>

<td><?= $row['fakultas'] ?></td>

<td><?= $row['jurusan'] ?></td>

<td><?= $row['username'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>