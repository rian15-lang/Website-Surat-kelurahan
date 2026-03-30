<?php
include '../../config/database.php';

$id = (int)$_GET['id'];
$q = mysqli_fetch_assoc(mysqli_query($con,"SELECT foto FROM galeri WHERE id='$id'"));

if($q['foto']){
  unlink("../../assets/img/galeri/".$q['foto']);
}

mysqli_query($con,"DELETE FROM galeri WHERE id='$id'");
header("Location: ../galeri.php");
