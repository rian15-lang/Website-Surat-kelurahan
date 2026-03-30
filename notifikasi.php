<?php
include '../../config/database.php';

header('Content-Type: application/json');

function countData($con,$table,$status){
    $q = mysqli_query($con,"SELECT COUNT(*) as jml FROM $table WHERE status='$status'");
    $d = mysqli_fetch_assoc($q);
    return (int)$d['jml'];
}

$data = [
    "surat"     => countData($con,"permohonan_surat","Diajukan"),
    "pengaduan" => countData($con,"pengaduan_warga","Diajukan"),
    "bansos"    => countData($con,"bansos_usulan","Diajukan"),
    "aspirasi"  => countData($con,"aspirasi_warga","Disampaikan")
];

$data["total"] = array_sum($data);

echo json_encode($data);
