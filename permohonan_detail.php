<?php
include '../includes/auth.php';
include '../config/database.php';

if(!isset($_GET['id'])){
    header("Location: permohonan_list.php");
    exit;
}

$id = (int)$_GET['id'];
$data = mysqli_query($con,"SELECT * FROM permohonan_surat WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Permohonan</title>

<?php include 'includes/header.php'; ?>
</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>


<div class="container mt-4">
<div class="card shadow">
<div class="card-header bg-info text-white">
Detail Permohonan Surat
</div>

<div class="card-body">

<table class="table table-bordered">
<tr><th>Kode</th><td><?= $row['kode_permohonan']; ?></td></tr>
<tr><th>Nama</th><td><?= $row['nama']; ?></td></tr>
<tr><th>NIK</th><td><?= $row['nik']; ?></td></tr>
<tr><th>Jenis Surat</th><td><?= $row['jenis_surat']; ?></td></tr>
<tr><th>Keperluan</th><td><?= $row['keperluan']; ?></td></tr>
<tr>
<th>File KTP</th>
<td>
<?php if($row['file_ktp']): ?>
<a href="../uploads/ktp/<?= $row['file_ktp']; ?>" target="_blank">Lihat File</a>
<?php else: ?>
-
<?php endif; ?>
</td>
</tr>
<tr><th>Status</th><td><?= $row['status']; ?></td></tr>
<tr><th>Tanggal</th><td><?= $row['created_at']; ?></td></tr>

<?php if($row['status']=='Tidak lanjut'): ?>
<tr><th>Alasan</th><td><?= $row['alasan_tidak_lanjut']; ?></td></tr>
<?php endif; ?>

</table>

<a href="permohonan_surat.php" class="btn btn-secondary">Kembali</a>
<a href="tindak_lanjut_permohonan_surat.php?id=<?= $row['id']; ?>" class="btn btn-primary pull pull-right">Tindak Lanjuti</a>

</div>
</div>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>


</body>
</html>