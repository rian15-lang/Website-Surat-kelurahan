<?php
include '../../config/database.php';

$online = mysqli_fetch_row(mysqli_query($con,"
    SELECT COUNT(DISTINCT ip_address) 
    FROM pengunjung
    WHERE created_at >= NOW() - INTERVAL 5 MINUTE
"))[0] ?? 0;

echo $online;
