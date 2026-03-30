<?php
include '../../config/database.php';

if (empty($_FILES['file']['name'])) die('File tidak ditemukan');

$tmp = $_FILES['file']['tmp_name'];

libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML(file_get_contents($tmp));
$rows = $dom->getElementsByTagName('tr');

$berhasil = 0;
$duplikat = 0;

foreach ($rows as $i => $row) {
    if ($i == 0) continue; // skip header

    $cols = $row->getElementsByTagName('td');
    if ($cols->length < 14) continue;

    $nkk   = trim($cols->item(1)->textContent);
    $nik   = trim($cols->item(2)->textContent);
    $nama  = trim($cols->item(3)->textContent);

    if ($nik == '' || $nama == '') continue;

    // cek duplikat
    $cek = mysqli_query($con,"SELECT id FROM penduduk WHERE nik='$nik'");
    if (mysqli_num_rows($cek)) {
        $duplikat++;
        continue;
    }

    mysqli_query($con,"INSERT INTO penduduk (
        nkk, nik, nama, jenis_kelamin, tempat_lahir, tanggal_lahir,
        agama, pekerjaan, pendidikan, status_pernikahan,
        alamat, telp, status, foto, created_at
    ) VALUES (
        '$nkk',
        '$nik',
        '".trim($cols->item(3)->textContent)."',
        '".trim($cols->item(4)->textContent)."',
        '".trim($cols->item(5)->textContent)."',
        '".trim($cols->item(6)->textContent)."',
        '".trim($cols->item(7)->textContent)."',
        '".trim($cols->item(8)->textContent)."',
        '".trim($cols->item(9)->textContent)."',
        '".trim($cols->item(10)->textContent)."',
        '".trim($cols->item(11)->textContent)."',
        '".trim($cols->item(12)->textContent)."',
        '".trim($cols->item(13)->textContent)."',
        '',
        NOW()
    )");

    $berhasil++;
}

header("Location: ../penduduk.php");
exit;
