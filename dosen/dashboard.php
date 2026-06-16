<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('dosen');
include '../config/database.php';

$user_id = $_SESSION['user_id'];

/* ==========================
   STATISTIK
========================== */

// Mahasiswa aktif
$q_mhs = mysqli_query($conn,"
SELECT COUNT(DISTINCT mahasiswa_id) total
FROM progress_skripsi
");
$total_mhs = mysqli_fetch_assoc($q_mhs)['total'] ?? 0;

// Total progress
$q_progress = mysqli_query($conn,"
SELECT COUNT(*) total
FROM progress_skripsi
");
$total_progress = mysqli_fetch_assoc($q_progress)['total'] ?? 0;

// Revisi
$q_revisi = mysqli_query($conn,"
SELECT COUNT(*) total
FROM progress_skripsi
WHERE status='revisi'
");
$total_revisi = mysqli_fetch_assoc($q_revisi)['total'] ?? 0;

// ACC
$q_acc = mysqli_query($conn,"
SELECT COUNT(*) total
FROM progress_skripsi
WHERE status='acc'
");
$total_acc = mysqli_fetch_assoc($q_acc)['total'] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Dosen</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_dosen.php'; ?>

<div class="main-content">

<!-- WELCOME -->

<div class="welcome-card">

<h2>👨‍🏫 Selamat Datang Dosen</h2>

<p>
Pantau perkembangan skripsi mahasiswa dan berikan feedback secara realtime.
</p>

</div>

<!-- CARD -->

<div class="cards">

<div class="card">
    <h3>👨‍🎓 Mahasiswa</h3>
    <p><?= $total_mhs ?></p>
</div>

<div class="card">
    <h3>📄 Total Progress</h3>
    <p><?= $total_progress ?></p>
</div>

<div class="card">
    <h3>✏️ Revisi</h3>
    <p><?= $total_revisi ?></p>
</div>

<div class="card">
    <h3>✅ Disetujui</h3>
    <p><?= $total_acc ?></p>
</div>

</div>

<!-- PROGRESS TERBARU -->

<div class="activity-card">

<h3>📋 Progress Terbaru Mahasiswa</h3>

<table class="modern-table">

<tr>
<th>NPM</th>
<th>Nama</th>
<th>Judul Progress</th>
<th>Status</th>
</tr>

<?php

$recent = mysqli_query($conn,"
SELECT
p.*,
m.npm,
m.nama
FROM progress_skripsi p
JOIN mahasiswa m
ON p.mahasiswa_id = m.id_mahasiswa
ORDER BY p.tanggal DESC
LIMIT 5
");

while($r=mysqli_fetch_assoc($recent)){
?>

<tr>

<td><?= $r['npm'] ?></td>

<td><?= $r['nama'] ?></td>

<td><?= $r['judul_progress'] ?></td>

<td>

<?php
if($r['status']=='revisi'){
echo "<span class='badge danger'>Revisi</span>";
}
elseif($r['status']=='acc'){
echo "<span class='badge success'>ACC</span>";
}
else{
echo "<span class='badge warning'>Proses</span>";
}
?>

</td>

</tr>

<?php } ?>

</table>

</div>

<!-- MENUNGGU REVIEW -->

<div class="activity-card" style="margin-top:20px;">

<h3>📌 Progress Menunggu Review</h3>

<table class="modern-table">

<tr>
<th>NPM</th>
<th>Nama</th>
<th>Judul Progress</th>
</tr>

<?php

$pending = mysqli_query($conn,"
SELECT
p.*,
m.npm,
m.nama
FROM progress_skripsi p
JOIN mahasiswa m
ON p.mahasiswa_id = m.id_mahasiswa
WHERE p.status='proses'
ORDER BY p.tanggal DESC
");

if(mysqli_num_rows($pending)>0){

while($p=mysqli_fetch_assoc($pending)){
?>

<tr>

<td><?= $p['npm'] ?></td>

<td><?= $p['nama'] ?></td>

<td><?= $p['judul_progress'] ?></td>

</tr>

<?php
}

}else{
?>

<tr>
<td colspan="3" style="text-align:center;">
Tidak ada progress yang menunggu review
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>