<?php
session_start();
include '../../config/database.php';

/* pastikan login */
if(!isset($_SESSION['admin'])){
  header("Location: ../index.php");
  exit;
}

$id_desa = $_SESSION['admin']['id_desa'];

/* validasi parameter */
if(!isset($_GET['id'])){
  header("Location: ../ttd.php");
  exit;
}

$id = intval($_GET['id']);

/* pastikan data milik desa ini */
$cek = mysqli_query($con,
  "SELECT id_ttd FROM ttd 
   WHERE id_ttd='$id' AND id_desa='$id_desa'"
);

if(mysqli_num_rows($cek) == 0){
  // data tidak ditemukan / bukan milik desa
  header("Location: ../ttd.php");
  exit;
}

/* hapus data */
mysqli_query($con,
  "DELETE FROM ttd 
   WHERE id_ttd='$id' AND id_desa='$id_desa'"
);

header("Location: ../ttd.php");
exit;
