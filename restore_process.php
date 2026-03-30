<?php
include '../../includes/auth.php';
include '../../config/database.php';

if(!isset($_FILES['file'])){
    die("File tidak ditemukan");
}

$backupDir = dirname(__DIR__,2) . "/assets/backup/";
$tempDir   = $backupDir . "temp_".time()."/";

if(!is_dir($tempDir)){
    mkdir($tempDir,0777,true);
}

$file = $_FILES['file']['tmp_name'];
$zip  = new ZipArchive;

if($zip->open($file) === TRUE){

    $zip->extractTo($tempDir);
    $zip->close();

    $sqlFile = glob($tempDir."*.sql");

    if(empty($sqlFile)){
        die("File SQL tidak ditemukan dalam ZIP");
    }

    $sqlPath = $sqlFile[0];
    $sql = file_get_contents($sqlPath);

    // Disable check
    mysqli_query($con,"SET FOREIGN_KEY_CHECKS=0");
    mysqli_query($con,"SET UNIQUE_CHECKS=0");

    // DROP semua tabel dulu (replace total)
    $result = mysqli_query($con,"SHOW TABLES");
    while($row = mysqli_fetch_row($result)){
        mysqli_query($con,"DROP TABLE `$row[0]`");
    }

    // Eksekusi multi query lebih aman
    if(mysqli_multi_query($con, $sql)){
        while(mysqli_more_results($con)){
            mysqli_next_result($con);
        }
    }else{
        die("Restore gagal: ".mysqli_error($con));
    }

    mysqli_query($con,"SET FOREIGN_KEY_CHECKS=1");
    mysqli_query($con,"SET UNIQUE_CHECKS=1");

    // LOG RESTORE
    $namaFile = $_FILES['file']['name'];
    $ukuran   = $_FILES['file']['size'];
    $aksi     = 'restore';
    $admin_id = $_SESSION['admin']['id'] ?? 0;

    mysqli_query($con,"INSERT INTO backup_log
        (filename,size,aksi,admin_id)
        VALUES
        ('$namaFile','$ukuran','$aksi','$admin_id')
    ");

    // Hapus folder sementara
    function deleteFolder($dir){
        if(is_dir($dir)){
            foreach(scandir($dir) as $file){
                if($file != '.' && $file != '..'){
                    $path = $dir.'/'.$file;
                    is_dir($path) ? deleteFolder($path) : unlink($path);
                }
            }
            rmdir($dir);
        }
    }

    deleteFolder($tempDir);

    echo "<script>
        alert('Restore berhasil ✅');
        window.location='../backup.php';
    </script>";

}else{
    die("Gagal membuka file ZIP");
}
?>
