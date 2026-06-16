<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('mahasiswa');
include '../config/database.php';

$user_id = $_SESSION['user_id'];
$mhs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE user_id='$user_id'"));
$riwayat = mysqli_query($conn, "SELECT r.*, d.bidang_keahlian 
                                FROM riwayat_bimbingan r 
                                JOIN dosen d ON r.dosen_id=d.id_dosen 
                                WHERE r.mahasiswa_id='".$mhs['npm']."' ORDER BY r.tanggal DESC");
$q_uploads = mysqli_query($conn, 
    "SELECT * FROM uploads 
     WHERE mahasiswa_id='$user_id' 
     ORDER BY tanggal_upload DESC");

?>
<!DOCTYPE html>
<html>
<head>
  <title>Riwayat Bimbingan</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  
<?php include '../includes/sidebar_mahasiswa.php'; ?>
<div class="main-content">

<h2 class="page-title">
📚 Riwayat Bimbingan
</h2>

<div class="card">

<table class="data-table">

<thead>
<tr>
<th>Tanggal</th>
<th>Catatan</th>
<th>Dosen</th>
</tr>
</thead>

<tbody>

<tr>
<td colspan="3">
Belum ada riwayat bimbingan
</td>
</tr>

</tbody>

</table>

</div>

<div class="card">

<table class="data-table">

<thead>
<tr>
<th>Jenis File</th>
<th>Status</th>
<th>Tanggal Upload</th>
<th>Feedback Dosen</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<!-- data progress -->

</tbody>

</table>

</div>

</div>

       <?php if (!empty($up['nama_file'])): ?>
         <button class="btn-download">Download</button>
      <?php else: ?>
        <?php while($up = mysqli_fetch_assoc($q_uploads)): ?>
          <tr>
            <td><?php echo $up['nama_file']; ?></td>
            <td><?php echo $up['jenis_file']; ?></td>
            <td><span class="badge <?php echo ($up['status']=='acc')?'green':(($up['status']=='revisi')?'orange':'gray'); ?>">
              <?php echo ucfirst($up['status']); ?>
            </span></td>
            <td><?php echo $up['tanggal_upload']; ?></td>
            <td><?php echo $up['feedback'] ?? '-'; ?></td>
            <td><button class="btn-download">Download</button></td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</section>

</body>
</html>
