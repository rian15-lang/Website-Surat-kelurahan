<?php
include '../../config/database.php';

$id = $_POST['id_desa'] ?? null;

$allowed = ['jpg','jpeg','png'];
$logo = null;

/* Upload logo */
if(!empty($_FILES['logo']['name'])){
  $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
  if(!in_array($ext, $allowed)){
    die('Format logo tidak valid');
  }
  if($_FILES['logo']['size'] > 2*1024*1024){
    die('Ukuran logo max 2MB');
  }

  $logo = time().'_'.$_FILES['logo']['name'];
  move_uploaded_file($_FILES['logo']['tmp_name'], "../../assets/img/".$logo);
}

if($id){
  $sql = "UPDATE desa SET
    nama_desa=?, kecamatan=?, kabupaten=?, provinsi=?, alamat_kantor=?,
    email=?, telp=?, jenis_desa=?, jenis_tingkat2=?".
    ($logo?", logo=?":"")."
    WHERE id_desa=?";
} else {
  $sql = "INSERT INTO desa
  (nama_desa,kecamatan,kabupaten,provinsi,alamat_kantor,email,telp,jenis_desa,jenis_tingkat2,logo)
  VALUES (?,?,?,?,?,?,?,?,?,?)";
}

$stmt = $con->prepare($sql);

$data = [
  $_POST['nama_desa'], $_POST['kecamatan'], $_POST['kabupaten'],
  $_POST['provinsi'], $_POST['alamat_kantor'], $_POST['email'],
  $_POST['telp'], $_POST['jenis_desa'], $_POST['jenis_tingkat2']
];

if($id){
  if($logo) $data[] = $logo;
  $data[] = $id;
}

$stmt->bind_param(str_repeat('s', count($data)), ...$data);
$stmt->execute();

header('Location: ../desa.php');
