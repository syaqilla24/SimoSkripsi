<?php

date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "monitoring_skripsi";

$conn = mysqli_connect(
    "sql310.infinityfree.com",
    "if0_42185038",
    "syaqillasofia24",
    "if0_42185038_SimoSkripsi"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>