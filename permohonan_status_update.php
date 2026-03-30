<?php
include '../../config/database.php';

if(!isset($_GET['id']) || !isset($_GET['status'])){
    header("Location: ../permohonan_surat.php");
    exit;
}

$id = (int)$_GET['id'];
$status = mysqli_real_escape_string($con,$_GET['status']);

mysqli_query($con,"UPDATE permohonan_surat 
                   SET status='$status' 
                   WHERE id='$id'");

header("Location: ../permohonan_surat.php");
