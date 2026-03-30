<?php
include '../../config/database.php';

mysqli_query($con,"INSERT INTO agenda (
id_desa, judul, deskripsi, lokasi, tanggal, jam, status
) VALUES (
'$_POST[id_desa]',
'$_POST[judul]',
'$_POST[deskripsi]',
'$_POST[lokasi]',
'$_POST[tanggal]',
'$_POST[jam]',
'$_POST[status]'
)");

header("Location: ../agenda.php");
