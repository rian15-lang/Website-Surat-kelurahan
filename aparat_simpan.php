<?php
session_start();
include '../../config/database.php';

if(isset($_POST['simpan'])){
  $id_desa = intval($_POST['id_desa']);
  $nama    = htmlspecialchars($_POST['nama']);
  $jabatan = htmlspecialchars($_POST['jabatan']);

  // ===== VALIDASI FOTO =====
  $foto = $_FILES['foto']['name'];
  $tmp  = $_FILES['foto']['tmp_name'];
  $size = $_FILES['foto']['size'];
  $ext  = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

  $allowed = ['jpg','jpeg','png'];

  if(!in_array($ext, $allowed)){
    die('Format foto tidak diizinkan!');
  }

  if($size > 2*1024*1024){
    die('Ukuran foto maksimal 2MB!');
  }

  $nama_foto = $nama.'_'.time().'_'.rand(100,999).'.'.$ext;
  $folder   = '../../assets/img/aparat/';

  if(!is_dir($folder)){
    mkdir($folder,0777,true);
  }

  move_uploaded_file($tmp, $folder.$nama_foto);

  mysqli_query($con, "
    INSERT INTO aparat_desa (id_desa,nama,jabatan,foto)
    VALUES ('$id_desa','$nama','$jabatan','$nama_foto')
  ");

  header('Location: ../aparat.php');
}
