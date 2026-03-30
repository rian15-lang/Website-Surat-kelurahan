<?php
include '../../includes/auth.php';
include '../../config/database.php';

if(!isset($_GET['id'])){
    header("Location: ../halaman.php");
    exit;
}

$id = (int) $_GET['id'];

// Cek dulu apakah data ada
$cek = mysqli_query($con, "SELECT id FROM halaman WHERE id='$id'");
if(mysqli_num_rows($cek) == 0){
    header("Location: ../halaman.php");
    exit;
}

// Hapus data
mysqli_query($con, "DELETE FROM halaman WHERE id='$id'");

header("Location: ../halaman.php");
exit;
?>
