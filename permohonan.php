<?php
include '../config/database.php';
include '../includes/auth.php';

$id_desa = $_SESSION['admin']['id_desa'] ?? 1;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Permohonan Surat</title>
<?php include 'includes/header.php'; ?>
</head>
<body>

<div class="d-flex">
<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">
<?php include 'includes/topbar.php'; ?>

<div class="container mt-4">
        
<h2>Filter Laporan Permohonan Surat</h2>
<div class="card mb-4">
                <div class="card-body">
<form method="GET" action="print_out/cetak_laporan_permohonan_surat.php" target="_blank">

<label>Tanggal Awal</label><br>
<input type="date" name="tgl_awal" required>
<br><br>

<label>Tanggal Akhir</label><br>
<input type="date" name="tgl_akhir" required>
<br><br>

<label>Jenis Surat</label><br>
<select name="ns" required>

<option value="">-- Pilih Jenis Surat --</option>

<?php
$q = mysqli_query($con,"SELECT * FROM template_surat");

while($t = mysqli_fetch_assoc($q)){
?>
<option value="<?= $t['nama_surat'] ?>">
<?= $t['nama_surat'] ?>
</option>
<?php } ?>

</select>

<br><br>

<button type="submit">Cetak Laporan</button>

<button type="submit"
        formaction="print_out/export_excel_permohonan_surat.php"
        formtarget="_blank">
Export Excel
</button>

</form>
</div>
</div>
</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>