<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('admin');
include '../config/database.php';

$search = '';

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

$query = mysqli_query($conn,"
SELECT
    p.*,
    m.npm,
    m.nama
FROM progress_skripsi p
JOIN mahasiswa m
ON p.mahasiswa_id = m.id_mahasiswa
WHERE m.npm LIKE '%$search%'
OR m.nama LIKE '%$search%'
OR p.judul_progress LIKE '%$search%'
ORDER BY p.tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Monitoring Progress</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_admin.php'; ?>

<div class="main-content">

<div class="page-header">

<h2>📊 Monitoring Progress Skripsi</h2>

<p>
Memantau seluruh progress mahasiswa secara realtime.
</p>

</div>

<div class="table-container">

<form method="GET" class="search-form">

<input
type="text"
name="search"
class="search-input"
placeholder="Cari NPM, Nama, atau Judul Progress..."
value="<?= $search ?>"
>

<button type="submit" class="btn-search">
🔍 Cari
</button>

</form>

<table class="data-table">

<thead>

<tr>
<th>NPM</th>
<th>Nama Mahasiswa</th>
<th>Judul Progress</th>
<th>Deskripsi</th>
<th>Status</th>
<th>Tanggal</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?= $row['npm'] ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['judul_progress'] ?></td>

<td>
<?= $row['deskripsi'] ?>
</td>

<td>

<?php
if($row['status']=='revisi'){
    echo "<span class='badge-status badge-revisi'>Revisi</span>";
}
elseif($row['status']=='disetujui'){
    echo "<span class='badge-status badge-acc'>Disetujui</span>";
}
else{
    echo "<span class='badge-status badge-proses'>Proses</span>";
}
?>

</td>

<td>
<?= date('d M Y',strtotime($row['tanggal'])) ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>