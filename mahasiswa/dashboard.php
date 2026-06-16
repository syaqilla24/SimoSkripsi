<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('mahasiswa');
include '../config/database.php';


$user_id = $_SESSION['user_id'];
$mhs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE user_id='$user_id'"));

// Progress skripsi mahasiswa -> hitung jumlah ACC dibanding total BAB
$q_acc = mysqli_query($conn, 
    "SELECT COUNT(*) as selesai 
     FROM progress_skripsi 
     WHERE mahasiswa_id='$user_id' AND status='acc'");
$row = mysqli_fetch_assoc($q_acc);
$selesai = $row['selesai'] ?? 0;

$total_bab = 5; // misalnya total BAB = 5
$progress = ($selesai / $total_bab) * 100;

// Total bimbingan
$q_bimbingan = mysqli_query($conn, 
    "SELECT COUNT(*) as total 
     FROM riwayat_bimbingan WHERE mahasiswa_id='$user_id'");
$total_bimbingan = mysqli_fetch_assoc($q_bimbingan)['total'] ?? 0;

// Total file upload
$q_upload = mysqli_query($conn, 
    "SELECT COUNT(*) as total 
     FROM uploads WHERE mahasiswa_id='$user_id'");
$total_upload = mysqli_fetch_assoc($q_upload)['total'] ?? 0;

// Revisi pending
$q_revisi = mysqli_query($conn, 
    "SELECT COUNT(*) as total 
     FROM progress_skripsi WHERE mahasiswa_id='$user_id' AND status='revisi'");
$revisi_pending = mysqli_fetch_assoc($q_revisi)['total'] ?? 0;

// BAB I
$q_bab1 = mysqli_query($conn, 
    "SELECT status FROM progress_skripsi 
     WHERE mahasiswa_id='$user_id' AND judul_progress='BAB I' 
     ORDER BY tanggal DESC LIMIT 1");
$status_bab1 = mysqli_fetch_assoc($q_bab1)['status'] ?? null;
$progress_bab1 = ($status_bab1 == 'acc') ? 100 : (($status_bab1 == 'revisi') ? 70 : 0);

// BAB II
$q_bab2 = mysqli_query($conn, 
    "SELECT status FROM progress_skripsi 
     WHERE mahasiswa_id='$user_id' AND judul_progress='BAB II' 
     ORDER BY tanggal DESC LIMIT 1");
$status_bab2 = mysqli_fetch_assoc($q_bab2)['status'] ?? null;
$progress_bab2 = ($status_bab2 == 'acc') ? 100 : (($status_bab2 == 'revisi') ? 70 : 0);

// BAB III
$q_bab3 = mysqli_query($conn, 
    "SELECT status FROM progress_skripsi 
     WHERE mahasiswa_id='$user_id' AND judul_progress='BAB III' 
     ORDER BY tanggal DESC LIMIT 1");
$status_bab3 = mysqli_fetch_assoc($q_bab3)['status'] ?? null;
$progress_bab3 = ($status_bab3 == 'acc') ? 100 : (($status_bab3 == 'revisi') ? 40 : 0);

// BAB IV
$q_bab4 = mysqli_query($conn, 
    "SELECT status FROM progress_skripsi 
     WHERE mahasiswa_id='$user_id' AND judul_progress='BAB IV' 
     ORDER BY tanggal DESC LIMIT 1");
$status_bab4 = mysqli_fetch_assoc($q_bab4)['status'] ?? null;
$progress_bab4 = ($status_bab4 == 'acc') ? 100 : 0;

// BAB V
$q_bab5 = mysqli_query($conn, 
    "SELECT status FROM progress_skripsi 
     WHERE mahasiswa_id='$user_id' AND judul_progress='BAB V' 
     ORDER BY tanggal DESC LIMIT 1");
$status_bab5 = mysqli_fetch_assoc($q_bab5)['status'] ?? null;
$progress_bab5 = ($status_bab5 == 'acc') ? 100 : 0;

function getProgressBab($conn, $user_id, $bab) {
    $q = mysqli_query($conn, 
        "SELECT status FROM progress_skripsi 
         WHERE mahasiswa_id='$user_id' AND judul_progress='$bab' 
         ORDER BY tanggal DESC LIMIT 1");
    $row = mysqli_fetch_assoc($q);
    $status = $row['status'] ?? null;

    if ($status == 'acc') {
        return 100; // selesai
    } elseif ($status == 'revisi') {
        return 50; // revisi, bisa kamu atur persentase sesuai kebutuhan
    } elseif ($status == 'proses') {
        return 20; // sedang proses
    } else {
        return 0; // belum ada progress
    }
}

// Contoh pemanggilan
$progress_bab1 = getProgressBab($conn, $user_id, 'BAB I');
$progress_bab2 = getProgressBab($conn, $user_id, 'BAB II');
$progress_bab3 = getProgressBab($conn, $user_id, 'BAB III');
$progress_bab4 = getProgressBab($conn, $user_id, 'BAB IV');
$progress_bab5 = getProgressBab($conn, $user_id, 'BAB V');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Mahasiswa</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_mahasiswa.php'; ?>

<div class="main-content">

<h2>Dashboard Mahasiswa</h2>

<p class="welcome-text">
Selamat datang, <?= $mhs['npm']; ?>
</p>

<!-- Statistik -->
<div class="cards">

<div class="card blue">
<h3>📊 Progress Skripsi</h3>
<p><?= $progress ?>%</p>
</div>

<div class="card green">
<h3>📅 Total Bimbingan</h3>
<p><?= $total_bimbingan ?></p>
</div>

<div class="card purple">
<h3>📂 File Upload</h3>
<p><?= $total_upload ?></p>
</div>

<div class="card orange">
<h3>📝 Revisi Pending</h3>
<p><?= $revisi_pending ?></p>
</div>

</div>

<!-- Progress Skripsi -->
<div class="dashboard-card">

<h3>📈 Progress Skripsi</h3>

<?php
$bab = [
'BAB I'=>$progress_bab1,
'BAB II'=>$progress_bab2,
'BAB III'=>$progress_bab3,
'BAB IV'=>$progress_bab4,
'BAB V'=>$progress_bab5
];

foreach($bab as $nama=>$nilai):
?>

<div class="progress-item">

<div class="progress-header">
<span><?= $nama ?></span>
<span><?= $nilai ?>%</span>
</div>

<div class="progress-bg">
<div class="progress-fill"
style="width:<?= $nilai ?>%">
</div>
</div>

</div>

<?php endforeach; ?>

</div>

<!-- Aktivitas Terbaru -->
<div class="dashboard-card">

<h3>📋 Aktivitas Terbaru</h3>

<?php

$q_activity = mysqli_query($conn,"
SELECT *
FROM progress_skripsi
WHERE mahasiswa_id='$user_id'
ORDER BY tanggal DESC
LIMIT 5
");

if(mysqli_num_rows($q_activity)>0):

while($a=mysqli_fetch_assoc($q_activity)):
?>

<div class="activity-item">

<div class="activity-status
<?= ($a['status']=='acc')
? 'success'
: (($a['status']=='revisi')
? 'warning'
: 'info') ?>">
</div>

<div>

<strong>
<?= $a['judul_progress'] ?>
</strong>

<p>
Status :
<?= strtoupper($a['status']) ?>
</p>

<small>
<?= date('d M Y',strtotime($a['tanggal'])) ?>
</small>

</div>

</div>

<?php
endwhile;
else:
?>

<div class="empty-state">

<h4>Belum Ada Aktivitas</h4>

<p>
Upload progress skripsi pertama untuk mulai monitoring.
</p>

</div>

<?php endif; ?>

</div>

<!-- Riwayat Upload -->
<div class="dashboard-card">

<h3>📂 Riwayat Upload</h3>

<table class="data-table">

<thead>
<tr>
<th>Nama File</th>
<th>Jenis Progress</th>
<th>Status</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php

$q_uploads = mysqli_query($conn,"
SELECT *
FROM progress_skripsi
WHERE mahasiswa_id='$user_id'
ORDER BY tanggal DESC
");

if(mysqli_num_rows($q_uploads)>0):

while($u=mysqli_fetch_assoc($q_uploads)):
?>

<tr>

<td><?= $u['file'] ?></td>

<td><?= $u['judul_progress'] ?></td>

<td>

<?php

if($u['status']=='acc'){
echo "<span class='badge-success'>ACC</span>";
}
elseif($u['status']=='revisi'){
echo "<span class='badge-warning'>REVISI</span>";
}
else{
echo "<span class='badge-info'>PROSES</span>";
}

?>

</td>

<td>
<?= date('d M Y',strtotime($u['tanggal'])) ?>
</td>

<td>

<a href="../uploads/<?= $u['file'] ?>"
class="btn-download">

Download

</a>

</td>

</tr>

<?php
endwhile;
else:
?>

<tr>
<td colspan="5">

<div class="empty-state">

<h4>📁 Belum Ada Upload</h4>

<p>
Belum ada progress skripsi yang diupload.
</p>

</div>

</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>