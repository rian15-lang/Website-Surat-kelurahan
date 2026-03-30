<?php
include '../../config/database.php';

$token = $_POST['token'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$q = mysqli_query($con,"SELECT * FROM pengguna
WHERE reset_token='$token'
AND reset_expired >= NOW()");

if(mysqli_num_rows($q)==0){
  die('Token tidak valid');
}

$user = mysqli_fetch_assoc($q);

mysqli_query($con,"UPDATE pengguna SET
password='$password',
reset_token=NULL,
reset_expired=NULL
WHERE id='{$user['id']}'");

echo "Password berhasil direset. <a href='login.php'>Login</a>";
