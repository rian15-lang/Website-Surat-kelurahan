<?php
include '../../config/database.php';

$id = (int) $_GET['id'];
mysqli_query($con,"DELETE FROM desa WHERE id_desa=$id");

header('Location: ../desa.php');
