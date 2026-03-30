<?php
include '../../config/database.php';

$id = $_GET['id'] ?? 0;

if($id){
    mysqli_query($con, "DELETE FROM bansos_usulan WHERE id='$id'");
}

header("Location: ../bansos.php");
exit;