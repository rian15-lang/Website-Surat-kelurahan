<?php
include '../../config/database.php';

$id_desa = $_POST['id_desa'];
$judul   = $_POST['judul'];
$desk    = $_POST['deskripsi'];
$id_kategori = $_POST['id_kategori'];
$file = $_FILES['file'];

$allowed = ['pdf','doc','docx','xls','xlsx','zip','rar'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
  die('Format file tidak diizinkan');
}

if ($file['size'] > 5 * 1024 * 1024) {
  die('Ukuran maksimal 5MB');
}

$nama_file = time().'_'.$file['name'];
$path = '../../assets/file/'.$nama_file;

if (!move_uploaded_file($file['tmp_name'], $path)) {
  die('Upload gagal');
}

mysqli_query($con,"
  INSERT INTO download
  (id_desa,id_kategori,judul,deskripsi,file,ekstensi,ukuran)
  VALUES
  ('$id_desa','$id_kategori','$judul','$desk','$nama_file','$ext','{$file['size']}')
");


header('Location: ../download.php');
exit;
