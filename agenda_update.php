<?php
include '../../config/database.php';

mysqli_query($con,"UPDATE agenda SET
judul='$_POST[judul]',
deskripsi='$_POST[deskripsi]',
lokasi='$_POST[lokasi]',
tanggal='$_POST[tanggal]',
jam='$_POST[jam]',
status='$_POST[status]'
WHERE id='$_POST[id]'
");

header("Location: ../agenda.php");
