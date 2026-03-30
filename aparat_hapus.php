<?php
include '../../config/database.php';

$id = intval($_GET['id']);

$data = mysqli_fetch_assoc(mysqli_query($con,
  "SELECT foto FROM aparat_desa WHERE id='$id'"
));

if($data && $data['foto']){
  $file = '../../assets/img/aparat/'.$data['foto'];
  if(file_exists($file)) unlink($file);
}

mysqli_query($con, "DELETE FROM aparat_desa WHERE id='$id'");

header('Location: ../aparat.php');
