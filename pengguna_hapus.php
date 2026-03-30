<?php
session_start();
include '../../config/database.php';

// VALIDASI LOGIN
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

// VALIDASI ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../pengguna.php?hapus=gagal");
    exit;
}

$id = (int) $_GET['id'];

// AMBIL DATA PENGGUNA
$q = mysqli_query($con, "SELECT * FROM pengguna WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: ../pengguna.php?hapus=notfound");
    exit;
}

/*
|--------------------------------------------------------------------------
| OPSIONAL: CEGAH HAPUS DIRI SENDIRI
|--------------------------------------------------------------------------
*/
if ($id == $_SESSION['admin']['id']) {
    header("Location: ../pengguna.php?hapus=forbidden");
    exit;
}

// HAPUS DATA
$hapus = mysqli_query($con, "DELETE FROM pengguna WHERE id='$id'");

if ($hapus) {
    header("Location: ../pengguna.php?hapus=ok");
} else {
    header("Location: ../pengguna.php?hapus=error");
}
exit;
