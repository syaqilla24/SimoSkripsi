<?php
function checkRole($role) {
    if ($_SESSION['role'] !== $role) {
        echo "<script>alert('Role akun tidak sesuai!'); window.location='../login.php';</script>";
        exit();
    }
}
?>
