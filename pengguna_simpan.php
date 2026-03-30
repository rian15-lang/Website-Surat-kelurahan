<?php
include '../../config/database.php';

$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// cek email / username
$cek = mysqli_query($con,"SELECT id FROM pengguna 
WHERE email='$_POST[email]' OR username='$_POST[username]'");
if(mysqli_num_rows($cek)>0){
  die("Email atau Username sudah digunakan");
}

mysqli_query($con,"INSERT INTO pengguna (
  id_desa,nama,username,email,password,level,status
) VALUES (
  '$_POST[id_desa]',
  '$_POST[nama]',
  '$_POST[username]',
  '$_POST[email]',
  '$password',
  '$_POST[level]',
  '$_POST[status]'
)");

header("location:../pengguna.php");
