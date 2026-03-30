<?php
include '../../config/database.php';

if (empty($_POST['foto_crop'])) {
    die('Foto belum dicrop');
}

$data = $_POST['foto_crop'];

if (strpos($data, 'base64,') === false) {
    die('Data foto tidak valid');
}

list(, $content) = explode(',', $data);
$image = base64_decode($content);

if ($image === false || strlen($image) < 5000) {
    die('Gagal decode gambar');
}

$nama_foto = time().'_galeri.jpg';
$path = "../../assets/img/galeri/".$nama_foto;

file_put_contents($path, $image);

// CEK HASIL
if (!file_exists($path) || filesize($path) < 5000) {
    unlink($path);
    die('File gagal disimpan');
}

mysqli_query($con,"INSERT INTO galeri (
  id_album, judul, foto, created_at
) VALUES (
  '$_POST[id_album]',
  '$_POST[judul]',
  '$nama_foto',
  NOW()
)");

header("Location: ../galeri.php");
exit;
