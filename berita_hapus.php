<?php
include '../config/database.php';
include '../includes/auth.php';

$id=intval($_GET['id']);
mysqli_query($con,"DELETE FROM berita WHERE id=$id");

header("Location: berita.php");
