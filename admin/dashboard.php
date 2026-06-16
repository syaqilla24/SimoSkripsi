<?php
include '../includes/session.php';
include '../includes/auth.php';
checkRole('admin');
include '../config/database.php';

/* =========================
   STATISTIK DASHBOARD
========================= */

// Total mahasiswa
$q_mhs = mysqli_query($conn,
"SELECT COUNT(*) total FROM mahasiswa");
$total_mhs = mysqli_fetch_assoc($q_mhs)['total'];

// Total dosen
$q_dosen = mysqli_query($conn,
"SELECT COUNT(*) total FROM dosen");
$total_dosen = mysqli_fetch_assoc($q_dosen)['total'];

// Mahasiswa yang sudah upload progress
$q_aktif = mysqli_query($conn,
"SELECT COUNT(DISTINCT mahasiswa_id) total
 FROM progress_skripsi");
$total_aktif = mysqli_fetch_assoc($q_aktif)['total'];

// Total revisi
$q_revisi = mysqli_query($conn,
"SELECT COUNT(*) total
 FROM progress_skripsi
 WHERE status='revisi'");
$total_revisi = mysqli_fetch_assoc($q_revisi)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/sidebar_admin.php'; ?>

<div class="main-content">

    <!-- WELCOME -->
    <div class="welcome-card">
        <h2>👋 Selamat Datang Admin</h2>
        <p>
            Kelola data mahasiswa, dosen, dan monitoring progress skripsi
            melalui dashboard ini.
        </p>
    </div>

    <h2 class="page-title">Dashboard Admin</h2>

    <!-- CARD -->
    <div class="cards">

        <div class="card">
            <h3>Total Mahasiswa</h3>
            <p><?= $total_mhs ?></p>
        </div>

        <div class="card">
            <h3>Total Dosen</h3>
            <p><?= $total_dosen ?></p>
        </div>

        <div class="card">
            <h3>Mahasiswa Aktif</h3>
            <p><?= $total_aktif ?></p>
        </div>

        <div class="card">
            <h3>Progress Direvisi</h3>
            <p><?= $total_revisi ?></p>
        </div>

    </div>

    <!-- TABEL -->
    <div class="activity-card">

        <h3>📋 Progress Terbaru</h3>

        <table class="modern-table">

            <thead>
                <tr>
                    <th>NPM</th>
                    <th>Judul Progress</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>

            <?php

            $recent = mysqli_query($conn,"
            SELECT p.*, m.npm
            FROM progress_skripsi p
            JOIN mahasiswa m
            ON p.mahasiswa_id = m.id_mahasiswa
            ORDER BY p.tanggal DESC
            LIMIT 5
            ");

            while($r = mysqli_fetch_assoc($recent))
            {
            ?>

            <tr>

                <td><?= $r['npm'] ?></td>

                <td><?= $r['judul_progress'] ?></td>

                <td>

                    <?php
                    if($r['status']=='disetujui')
                    {
                        echo "<span class='badge success'>Disetujui</span>";
                    }
                    elseif($r['status']=='revisi')
                    {
                        echo "<span class='badge danger'>Revisi</span>";
                    }
                    else
                    {
                        echo "<span class='badge warning'>Menunggu</span>";
                    }
                    ?>

                </td>

                <td><?= $r['tanggal'] ?></td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>