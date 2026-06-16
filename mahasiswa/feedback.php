<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('mahasiswa');
include '../config/database.php';

$user_id = $_SESSION['user_id'];
$mhs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE user_id='$user_id'"));
$feedback = mysqli_query($conn, "SELECT f.*, d.bidang_keahlian 
                                 FROM feedback f 
                                 JOIN dosen d ON f.dosen_id=d.id_dosen 
                                 JOIN progress_skripsi p ON f.progress_id=p.id_progress 
                                 WHERE p.mahasiswa_id='".$mhs['npm']."' ORDER BY f.tanggal DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Feedback Dosen</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/sidebar_mahasiswa.php'; ?>
<div class="main-content">
  <h2>Feedback Dosen</h2>
  <table>
    <tr><th>Tanggal</th><th>Komentar</th><th>Revisi</th><th>Dosen</th></tr>
    <?php while($row=mysqli_fetch_assoc($feedback)){ ?>
      <tr>
        <td><?php echo $row['tanggal']; ?></td>
        <td><?php echo $row['komentar']; ?></td>
        <td><?php echo $row['revisi']; ?></td>
        <td><?php echo $row['bidang_keahlian']; ?></td>
      </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>
