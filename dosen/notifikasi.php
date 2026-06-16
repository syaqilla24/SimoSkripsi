<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('dosen');
include '../config/database.php';

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT *
FROM notifikasi
WHERE user_id='$user_id'
ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/sidebar_dosen.php'; ?>

<div class="main-content">

<h2 class="page-title">Notifikasi</h2>

<div class="dashboard-card">

<?php if(mysqli_num_rows($query) > 0){ ?>

<?php while($n = mysqli_fetch_assoc($query)){ ?>

<div class="notification-item">

<p><?= $n['pesan']; ?></p>

<small>
<?= date('d M Y H:i', strtotime($n['tanggal'])); ?>
</small>

</div>

<?php } ?>

<?php } else { ?>

<div class="empty-state">

<h3>🔔 Belum Ada Notifikasi</h3>

<p>
Notifikasi akan muncul ketika mahasiswa
mengupload progress skripsi.
</p>

</div>

<?php } ?>

</div>

</div>

</body>
</html>