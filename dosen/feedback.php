<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('dosen');
include '../config/database.php';

if(!isset($_GET['id'])){
    header("Location: progress_mahasiswa.php");
    exit();
}

$id = $_GET['id'];

$progress = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM progress_skripsi WHERE id_progress='$id'"));

if(isset($_POST['submit'])){

    $komentar = $_POST['komentar'];
    $status   = $_POST['status'];

    // simpan feedback
    mysqli_query($conn,"
    INSERT INTO feedback
    (
        progress_id,
        komentar,
        revisi,
        tanggal
    )
    VALUES
    (
        '$id',
        '$komentar',
        '$status',
        NOW()
    )
    ");

    // update status progress
    mysqli_query($conn,"
    UPDATE progress_skripsi
    SET status='$status'
    WHERE id_progress='$id'
    ");

    // cari pemilik progress
    $getProgress = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT mahasiswa_id
    FROM progress_skripsi
    WHERE id_progress='$id'
    "));

    $id_mahasiswa = $getProgress['mahasiswa_id'];

    // ambil user mahasiswa
    $getMhs = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT user_id
    FROM mahasiswa
    WHERE id_mahasiswa='$id_mahasiswa'
    "));

    $user_mhs = $getMhs['user_id'];

    // buat notifikasi
    mysqli_query($conn,"
    INSERT INTO notifikasi
    (
        user_id,
        pesan,
        status,
        tanggal
    )
    VALUES
    (
        '$user_mhs',
        'Dosen telah memberikan feedback: $status',
        'belum_dibaca',
        NOW()
    )
    ");

    echo "
    <script>
    alert('Feedback berhasil dikirim');
    window.location='progress_mahasiswa.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_dosen.php'; ?>

<div class="main-content">

<h2>Feedback Dosen</h2>

<form method="POST">

<textarea name="komentar"
placeholder="Masukkan feedback"></textarea>

<select name="status">
  <option value="proses">Proses</option>
  <option value="revisi">Revisi</option>
  <option value="acc">ACC</option>
</select>

<button type="submit" name="submit">
Kirim Feedback
</button>

</form>

</div>
</body>
</html>