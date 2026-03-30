<?php
include '../../config/database.php';

if (!isset($_GET['id'])) {
  header("location:../penduduk.php");
  exit;
}

$id = intval($_GET['id']);

// Ambil data foto
$q = mysqli_query($con, "SELECT foto FROM penduduk WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if ($data) {
  $foto = $data['foto'];
  $path = "../../assets/img/penduduk/" . $foto;

  // Hapus file foto jika ada
  if (!empty($foto) && file_exists($path)) {
    unlink($path);
  }

  // Hapus data penduduk
  mysqli_query($con, "DELETE FROM penduduk WHERE id='$id'");
}

header("location:../penduduk.php");
exit;
