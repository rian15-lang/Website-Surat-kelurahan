<?php
include '../../config/database.php';

$id        = $_POST['id'];
$foto_lama = $_POST['foto_lama'];

$folder = "../../assets/img/penduduk/";
$foto   = $foto_lama; // default

// CEK JIKA ADA FOTO BARU
if (!empty($_FILES['foto']['name'])) {

    $nama_file = $_FILES['foto']['name'];
    $tmp       = $_FILES['foto']['tmp_name'];
    $size      = $_FILES['foto']['size'];
    $error     = $_FILES['foto']['error'];

    $ext       = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $allowed   = ['jpg','jpeg','png'];

    // VALIDASI ERROR UPLOAD
    if ($error !== 0) {
        die('Upload foto gagal');
    }

    // VALIDASI EKSTENSI
    if (!in_array($ext, $allowed)) {
        die('Format foto harus JPG, JPEG, atau PNG');
    }

    // VALIDASI UKURAN (2MB)
    if ($size > 2000000) {
        die('Ukuran foto maksimal 2MB');
    }

    // HAPUS FOTO LAMA JIKA ADA
    if (!empty($foto_lama) && file_exists($folder . $foto_lama)) {
        unlink($folder . $foto_lama);
    }

    // NAMA FOTO BARU AMAN
    $foto = 'penduduk_' . time() . '.' . $ext;
    move_uploaded_file($tmp, $folder . $foto);
}

// UPDATE DATA
mysqli_query($con, "UPDATE penduduk SET
  nkk='$_POST[nkk]',
  nik='$_POST[nik]',
  nama='$_POST[nama]',
  jenis_kelamin='$_POST[jenis_kelamin]',
  tempat_lahir='$_POST[tempat_lahir]',
  tanggal_lahir='$_POST[tanggal_lahir]',
  agama='$_POST[agama]',
  pekerjaan='$_POST[pekerjaan]',
  pendidikan='$_POST[pendidikan]',
  status_pernikahan='$_POST[status_pernikahan]',
  alamat='$_POST[alamat]',
  telp='$_POST[telp]',
  status='$_POST[status]',
  foto='$foto'
WHERE id='$id'");

// REDIRECT
header("Location: ../penduduk.php");
exit;
