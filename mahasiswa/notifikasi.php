<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('mahasiswa');
include '../config/database.php';

$user_id = $_SESSION['user_id'];

$q = mysqli_query($conn,"
SELECT *
FROM notifikasi
WHERE user_id='$user_id'
ORDER BY tanggal DESC
");

$total_notif = mysqli_num_rows($q);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Notifikasi Mahasiswa</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_mahasiswa.php'; ?>

<div class="main-content">

<div class="notif-header">

<h2>🔔 Notifikasi Mahasiswa</h2>

<span class="notif-badge">
<?= $total_notif ?>
</span>

</div>

<?php if($total_notif > 0){ ?>

<div class="notification-container">

<?php while($n = mysqli_fetch_assoc($q)){ ?>

<div class="notification-card">

<div class="notification-icon">

<?php
if($n['status'] == 'belum_dibaca'){
    echo "📩";
}else{
    echo "✅";
}
?>

</div>

<div class="notification-content">

<h4>

<?php
if($n['status'] == 'belum_dibaca'){
    echo "Notifikasi Baru";
}else{
    echo "Sudah Dibaca";
}
?>

</h4>

<p>
<?= $n['pesan']; ?>
</p>

<span class="notification-time">
<?= date('d M Y H:i',strtotime($n['tanggal'])); ?>
</span>

</div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="notification-empty">

<div class="empty-icon">
🔔
</div>

<h3>Belum Ada Notifikasi</h3>

<p>
Belum ada notifikasi yang masuk.
Silakan upload progress skripsi atau tunggu feedback dari dosen.
</p>

<a href="upload_progress.php"
class="btn-gradient">

Upload Progress

</a>

</div>

<?php } ?>

</div>

</body>
</html>