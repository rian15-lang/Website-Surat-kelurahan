<?php
include '../../config/database.php';

$folder   = "../../assets/img/penduduk/";
$allowed  = ['jpg','jpeg','png'];

$nik = $_POST['nik'];

// =====================
// CEK NIK DUPLIKAT
// =====================
$cek = mysqli_query($con, "SELECT id FROM penduduk WHERE nik='$nik' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    die('❌ NIK sudah terdaftar, data tidak boleh duplikat');
}

// =====================
// VALIDASI UPLOAD FOTO
// =====================
if (empty($_FILES['foto']['name'])) {
    die('Foto wajib diupload');
}

$nama_file = $_FILES['foto']['name'];
$tmp       = $_FILES['foto']['tmp_name'];
$size      = $_FILES['foto']['size'];
$error     = $_FILES['foto']['error'];
$ext       = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

if ($error !== 0) {
    die('Upload foto gagal');
}

if (!in_array($ext, $allowed)) {
    die('Format foto harus JPG, JPEG, atau PNG');
}

if ($size > 2000000) {
    die('Ukuran foto maksimal 2MB');
}

// =====================
// UPLOAD FOTO
// =====================
$nama_foto = 'penduduk_' . time() . '.' . $ext;
move_uploaded_file($tmp, $folder . $nama_foto);

// =====================
// INSERT DATABASE
// =====================
mysqli_query($con, "INSERT INTO penduduk (
  nkk, nik, nama, jenis_kelamin, tempat_lahir, tanggal_lahir,
  agama, pekerjaan, pendidikan, status_pernikahan,
  alamat, telp, status, foto, created_at
) VALUES (
  '$_POST[nkk]',
  '$nik',
  '$_POST[nama]',
  '$_POST[jenis_kelamin]',
  '$_POST[tempat_lahir]',
  '$_POST[tanggal_lahir]',
  '$_POST[agama]',
  '$_POST[pekerjaan]',
  '$_POST[pendidikan]',
  '$_POST[status_pernikahan]',
  '$_POST[alamat]',
  '$_POST[telp]',
  '$_POST[status]',
  '$nama_foto',
  NOW()
)");

// =====================
// REDIRECT
// =====================
header("Location: ../penduduk.php");
exit;
