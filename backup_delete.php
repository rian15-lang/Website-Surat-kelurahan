<?php
include '../../includes/auth.php';
include '../../config/database.php';

if(!isset($_GET['id'])){
    header("Location: ../backup.php");
    exit;
}

$id = (int)$_GET['id'];
$id_admin = $_SESSION['admin']['id'] ?? 0;

// Ambil data file dari database
$q = mysqli_query($con,"SELECT filename FROM backup_log WHERE id=$id AND aksi='backup'");
$data = mysqli_fetch_assoc($q);

if($data){

    $backupDir = dirname(__DIR__,2) . "/assets/backup/";
    $filePath  = $backupDir . $data['filename'];

    // Hapus file jika ada
    if(file_exists($filePath)){
        unlink($filePath);
    }

    // Hapus data backup asli
    mysqli_query($con,"DELETE FROM backup_log WHERE id=$id");

}

header("Location: ../backup.php");
exit;
?>
