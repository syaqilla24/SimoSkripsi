<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('dosen');
include '../config/database.php';

$query = mysqli_query($conn,
"SELECT progress_skripsi.*, mahasiswa.npm
FROM progress_skripsi
JOIN mahasiswa ON progress_skripsi.mahasiswa_id = mahasiswa.user_id
ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Progress Mahasiswa</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_dosen.php'; ?>

<div class="main-content">

<h2 class="page-title">
Progress Mahasiswa
</h2>

<div class="table-container">

<table class="data-table">

<thead>
<tr>
  <th>NPM</th>
  <th>Judul Progress</th>
  <th>Status</th>
  <th>Tanggal</th>
  <th>Dokumen</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?= $row['npm'] ?></td>

<td><?= $row['judul_progress'] ?></td>

<td>

<?php
$status = strtolower($row['status']);

if($status == 'selesai'){
    echo "<span class='badge-success'>Selesai</span>";
}
elseif($status == 'revisi'){
    echo "<span class='badge-warning'>Revisi</span>";
}
else{
    echo "<span class='badge-info'>Diproses</span>";
}
?>

</td>

<td><?= $row['tanggal'] ?></td>

<td>

<a
href="../uploads/<?= $row['file'] ?>"
class="btn-download">

Download

</a>

</td>

<td>

<a
href="feedback.php?id=<?= $row['id_progress'] ?>"
class="btn-feedback">

Feedback

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php while($row = mysqli_fetch_assoc($query)) { ?>

<tr>
  <td><?= $row['npm'] ?></td>
  <td><?= $row['judul_progress'] ?></td>
  <td><?= $row['status'] ?></td>
  <td><?= $row['tanggal'] ?></td>

  <td>
    <a href="../uploads/<?= $row['file'] ?>">
      Download
    </a>
  </td>

  <td>
    <a href="feedback.php?id=<?= $row['id_progress'] ?>">
      Feedback
    </a>
  </td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</body>
</html>