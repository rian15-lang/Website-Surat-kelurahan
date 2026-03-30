<?php
include '../../config/database.php';

if(isset($_POST['update'])){
  $id     = intval($_POST['id']);
  $nama   = htmlspecialchars($_POST['nama']);
  $jabatan= htmlspecialchars($_POST['jabatan']);
  $lama   = $_POST['foto_lama'];

  if(!empty($_FILES['foto']['name'])){
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    $size = $_FILES['foto']['size'];
    $ext  = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if(!in_array($ext,$allowed)) die('Format foto tidak valid');
    if($size > 2*1024*1024) die('Foto maksimal 2MB');

    $baru = $nama.'_'.time().'_'.rand(100,999).'.'.$ext;
    move_uploaded_file($tmp,'../../assets/img/aparat/'.$baru);

    if($lama && file_exists('../../assets/img/aparat/'.$lama)){
      unlink('../../assets/img/aparat/'.$lama);
    }

    mysqli_query($con,"
      UPDATE aparat_desa SET
      nama='$nama', jabatan='$jabatan', foto='$baru'
      WHERE id='$id'
    ");
  } else {
    mysqli_query($con,"
      UPDATE aparat_desa SET
      nama='$nama', jabatan='$jabatan'
      WHERE id='$id'
    ");
  }

  header('Location: ../aparat.php');
}
