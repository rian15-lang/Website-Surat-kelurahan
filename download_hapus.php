<?php
include '../../config/database.php';

$id = $_GET['id'];

$q = mysqli_query($con,"SELECT file FROM download WHERE id='$id'");
$r = mysqli_fetch_assoc($q);

$file = '../../assets/file/'.$r['file'];
if (file_exists($file)) unlink($file);

mysqli_query($con,"DELETE FROM download WHERE id='$id'");

header('Location: ../download.php');
exit;
