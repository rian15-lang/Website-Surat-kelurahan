<?php
include '../../config/database.php';

$id = $_POST['id'];

// cek username/email milik user lain
$cek = mysqli_query($con,"SELECT id FROM pengguna 
WHERE (username='$_POST[username]' OR email='$_POST[email]')
AND id!='$id'");
if(mysqli_num_rows($cek)>0){
  die('Username atau Email sudah digunakan');
}

// jika password diisi → update password
if(!empty($_POST['password'])){
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $sqlPass = ", password='$password'";
}else{
  $sqlPass = "";
}

mysqli_query($con,"UPDATE pengguna SET
nama='$_POST[nama]',
username='$_POST[username]',
email='$_POST[email]',
level='$_POST[level]',
status='$_POST[status]'
$sqlPass
WHERE id='$id'
AND id_desa='$_POST[id_desa]'
");

header("location:../pengguna.php");
exit;
