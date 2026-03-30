<?php
include '../../config/database.php';

$id = $_GET['id'] ?? 0;

if($id){
    mysqli_query($con, "DELETE FROM permohonan_surat WHERE id='$id'");
}

/* kembali ke halaman sebelumnya */
header("Location: ../permohonan_surat.php");
exit;