<?php
include '../includes/auth.php';

include '../config/database.php';

if(!isset($_GET['id'])){
    header("Location: aspirasi.php");
    exit;
}

$id = (int)$_GET['id'];
$data = mysqli_query($con,"SELECT * FROM aspirasi_warga WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(!$row){
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Aspirasi</title>

<?php include 'includes/header.php'; ?>
</head>

<body>

<div class="d-flex">

<!-- SIDEBAR -->
<?php include 'includes/sidebar.php'; ?>

<!-- MAIN -->
<div class="main w-100">

<!-- TOPBAR -->
<?php include 'includes/topbar.php'; ?>

<!-- CONTENT -->
<div class="container-fluid p-4">

<div class="card shadow">
<div class="card-header bg-info text-white">
Detail Aspirasi
</div>

<div class="card-body">

<table class="table table-bordered">
<tr>
    <th width="200">Nama</th>
    <td><?= htmlspecialchars($row['nama']); ?></td>
</tr>

<tr>
    <th>Tanggal</th>
    <td><?= date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>
</tr>

<tr>
    <th>Isi Aspirasi</th>
    <td><?= nl2br(htmlspecialchars($row['isi'])); ?></td>
</tr>

</table>

<a href="aspirasi.php" class="btn btn-secondary">
Kembali
</a>

</div>
</div>

</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>
