<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('mahasiswa');
include '../config/database.php';

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT
    users.nama AS nama_user,
    users.email AS email_user,
    mahasiswa.*
FROM mahasiswa
JOIN users
ON mahasiswa.user_id = users.id
WHERE mahasiswa.user_id='$user_id'
");

$mhs = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $fakultas = $_POST['fakultas'];
    $jurusan  = $_POST['jurusan'];
    $judul    = $_POST['judul'];

    mysqli_query($conn,"
    UPDATE mahasiswa
    SET
        fakultas='$fakultas',
        jurusan='$jurusan',
        judul_skripsi='$judul'
    WHERE user_id='$user_id'
    ");

    echo "
    <script>
    alert('Profil berhasil diperbarui');
    window.location='profil.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>Profil Mahasiswa</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_mahasiswa.php'; ?>

<div class="main-content">

<div class="profile-card">

<h2>Profil Mahasiswa</h2>

<form method="POST">

<div class="profile-group">
<label>Nama Lengkap</label>

<input
type="text"
value="<?= $mhs['nama_user']; ?>"
readonly>
</div>

<div class="profile-group">
<label>NPM</label>

<input
type="text"
value="<?= $mhs['npm']; ?>"
readonly>
</div>

<div class="profile-group">
<label>Email</label>

<input
type="email"
value="<?= $mhs['email_user']; ?>"
readonly>
</div>

<div class="profile-group">
<label>Fakultas</label>

<input
type="text"
name="fakultas"
value="<?= $mhs['fakultas']; ?>"
placeholder="Masukkan Fakultas">
</div>

<div class="profile-group">
<label>Jurusan</label>

<input
type="text"
name="jurusan"
value="<?= $mhs['jurusan']; ?>"
placeholder="Masukkan Jurusan">
</div>

<div class="profile-group">
<label>Judul Skripsi</label>

<textarea
name="judul"
rows="5"
placeholder="Masukkan Judul Skripsi"><?= $mhs['judul_skripsi']; ?></textarea>
</div>

<button
type="submit"
name="update"
class="btn-gradient">

Update Profil

</button>

</form>

</div>

</div>

</body>
</html>