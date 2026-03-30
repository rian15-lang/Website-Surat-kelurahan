<?php
include '../../includes/auth.php';
include "../../config/database.php";

$database = $con->query("SELECT DATABASE()")->fetch_row()[0];
$backupDir = dirname(__DIR__,2) . "/assets/backup/";


if(!is_dir($backupDir)){
    mkdir($backupDir, 0777, true);
}

/* AUTO CLEANUP > 7 HARI */
$limit = time() - (7*24*60*60);

$oldFiles = glob($backupDir."*.zip");
foreach($oldFiles as $old){
    if(filemtime($old) < $limit){

        $nama = basename($old);
        unlink($old);

        mysqli_query($con,"DELETE FROM backup_log WHERE filename='$nama'");
    }
}


$filename = "backup_".$database."_".date("Ymd_His");
$sqlFile = $backupDir.$filename.".sql";
$zipFile = $backupDir.$filename.".zip";

/* MULAI EXPORT */
$sqlScript = "-- Backup Database: $database\n";
$sqlScript .= "-- Generated: ".date("Y-m-d H:i:s")."\n\n";

$tables = [];
$result = mysqli_query($con, "SHOW TABLES");

while($row = mysqli_fetch_row($result)){
    $tables[] = $row[0];
}

foreach($tables as $table){

    /* DROP TABLE */
    $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n";

    /* CREATE TABLE */
    $create = mysqli_query($con, "SHOW CREATE TABLE `$table`");
    $row2 = mysqli_fetch_row($create);
    $sqlScript .= $row2[1].";\n\n";

    /* INSERT DATA */
    $data = mysqli_query($con, "SELECT * FROM `$table`");

    while($row3 = mysqli_fetch_assoc($data)){
        $columns = array_keys($row3);
        $values  = array_map(function($value) use ($con){
            return isset($value) ? "'".mysqli_real_escape_string($con,$value)."'" : "NULL";
        }, array_values($row3));

        $sqlScript .= "INSERT INTO `$table` (`".implode("`,`",$columns)."`) VALUES (".implode(",",$values).");\n";
    }

    $sqlScript .= "\n\n";
}

/* SIMPAN FILE SQL */
file_put_contents($sqlFile, $sqlScript);

/* COMPRESS ZIP */
$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
    $zip->addFile($sqlFile, basename($sqlFile));
    $zip->close();
}

/* HAPUS SQL */
unlink($sqlFile);

/* LOG */
$namaFile = basename($zipFile);
$ukuran   = filesize($zipFile);
//$tanggal  = date("Y-m-d H:i:s");
$aksi  = 'backup';

$user     = $_SESSION['admin']['id'];

mysqli_query($con,"INSERT INTO backup_log 
    (filename, size, aksi, admin_id) 
    VALUES 
    ('$namaFile','$ukuran','$aksi','$user')
");


/* DOWNLOAD */
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="'.basename($zipFile).'"');
readfile($zipFile);
exit;
?>
