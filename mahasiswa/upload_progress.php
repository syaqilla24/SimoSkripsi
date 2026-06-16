<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('mahasiswa');
include '../config/database.php';

$user_id = $_SESSION['user_id'];
$mhs = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM mahasiswa WHERE user_id='$user_id'"
    )
);

$id_mahasiswa = $mhs['id_mahasiswa'];

if(isset($_POST['upload'])){

    $judul      = mysqli_real_escape_string($conn,$_POST['judul']);
    $deskripsi  = mysqli_real_escape_string($conn,$_POST['deskripsi']);

    $file       = $_FILES['file']['name'];
    $tmp        = $_FILES['file']['tmp_name'];
    $size       = $_FILES['file']['size'];

    $folder = "../assets/uploads/";

    if(!file_exists($folder)){
        mkdir($folder,0777,true);
    }

    if($size > 10485760){

        echo "
        <script>
        alert('Ukuran file maksimal 10 MB');
        </script>
        ";

    }else{

        $nama_file = time().'_'.$file;

        if(move_uploaded_file($tmp,$folder.$nama_file)){

            mysqli_query($conn,"
            INSERT INTO progress_skripsi
            (
                mahasiswa_id,
                judul_progress,
                deskripsi,
                file,
                tanggal,
                status
            )
            VALUES
            (
                '$id_mahasiswa',
                '$judul',
                '$deskripsi',
                '$nama_file',
                NOW(),
                'proses'
            )
            ");

            echo "
            <script>
            alert('Progress berhasil diupload');
            window.location='upload_progress.php';
            </script>
            ";

        }else{

            echo "
            <script>
            alert('Upload file gagal');
            </script>
            ";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Upload Progress Skripsi</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include '../includes/sidebar_mahasiswa.php'; ?>

<div class="main-content">

<h2 class="page-title">
📤 Upload Progress Skripsi
</h2>

<div class="upload-card">

<form method="POST" enctype="multipart/form-data">

<label>Judul Progress</label>

<input
type="text"
name="judul"
placeholder="Contoh : BAB I Pendahuluan"
required>

<label>Deskripsi Progress</label>

<textarea
name="deskripsi"
rows="4"
placeholder="Jelaskan progress yang telah dikerjakan"
required></textarea>

<label>Upload Dokumen</label>

<div class="upload-area" id="upload-area">

    <div class="upload-icon">
        ⬆
    </div>

    <p>
        Klik untuk upload atau drag & drop
    </p>

    <small>
        PDF, DOC, DOCX • Maksimal 10 MB
    </small>

    <input
        type="file"
        name="file"
        id="file-input"
        accept=".pdf,.doc,.docx"
        required>

</div>

<div id="file-name" class="selected-file">
Belum ada file dipilih
</div>

<button
type="submit"
name="upload"
class="btn-gradient">

Upload Progress

</button>

</form>

</div>

<section class="dashboard-card">

<h3>📂 Riwayat Upload</h3>

<table class="data-table">

<thead>
<tr>
    <th>Judul</th>
    <th>Deskripsi</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>File</th>
</tr>
</thead>

<tbody>

<?php
$id_mahasiswa = $mhs['id_mahasiswa'];

$query = mysqli_query($conn,"
SELECT *
FROM progress_skripsi
WHERE mahasiswa_id='$id_mahasiswa'
ORDER BY tanggal DESC
");

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

<td>
<?= $row['judul_progress']; ?>
</td>

<td>
<?= $row['deskripsi']; ?>
</td>

<td>

<?php

if($row['status']=='acc'){
    echo "<span class='badge-success'>ACC</span>";
}
elseif($row['status']=='revisi'){
    echo "<span class='badge-warning'>Revisi</span>";
}
else{
    echo "<span class='badge-info'>Proses</span>";
}

?>

</td>

<td>
<?= date('d M Y',strtotime($row['tanggal'])); ?>
</td>

<td>

<a
href="../assets/uploads/<?= $row['file']; ?>"
target="_blank"
class="btn-download">

Download

</a>

</td>

</tr>

<?php
}
}else{
?>

<tr>
<td colspan="5" align="center">

Belum ada progress yang diupload

</td>
</tr>

<?php } ?>

</tbody>

</table>

</section>

</div>
<script>

document
.getElementById("file-input")
.addEventListener("change", function(){

    let fileName =
    this.files.length > 0
    ? this.files[0].name
    : "Belum ada file dipilih";

    document
    .getElementById("file-name")
    .innerHTML = "📄 " + fileName;

});

</script>
</body>
</html>