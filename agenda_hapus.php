<?php
include '../../config/database.php';

$id = (int)$_GET['id'];
mysqli_query($con,"DELETE FROM agenda WHERE id='$id'");
header("Location: ../agenda.php");
