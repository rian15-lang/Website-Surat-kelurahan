<?php
include '../../config/database.php';

$id = $_POST['id'];
$status = $_POST['status'];
$tindak = $_POST['tindak_lanjut'];

mysqli_query($con,"UPDATE bansos_usulan 
SET status='$status',
    tindak_lanjut='$tindak'
WHERE id='$id'");

echo "sukses";
