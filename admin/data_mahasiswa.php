<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('admin');
include '../config/database.php';

$search = '';

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$query = mysqli_query($conn,"
SELECT
    mahasiswa.*,
    users.nama,
    users.email
FROM mahasiswa
JOIN users
ON mahasiswa.user_id = users.id
WHERE mahasiswa.npm LIKE '%$search%'
   OR users.nama LIKE '%$search%'
ORDER BY mahasiswa.npm ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_admin.php'; ?>

<div class="main-content">

    <div class="page-header">
        <h2>🎓 Data Mahasiswa</h2>
        <p>Kelola dan cari data mahasiswa skripsi</p>
    </div>

    <div class="table-container">

        <form method="GET" class="search-form">

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="🔍 Cari berdasarkan NPM atau Nama Mahasiswa..."
                value="<?= $search ?>"
            >

            <button type="submit" class="btn-search">
                Cari
            </button>

        </form>

        <table class="data-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Fakultas</th>
                    <th>Jurusan</th>
                    <th>Judul Skripsi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $no = 1;

            while($row = mysqli_fetch_assoc($query)){
            ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['npm'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['fakultas'] ?></td>
                <td><?= $row['jurusan'] ?></td>
                <td><?= $row['judul_skripsi'] ?></td>
            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>