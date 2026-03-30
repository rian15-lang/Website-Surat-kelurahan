<?php
include '../includes/auth.php';

include '../config/database.php';
$query = mysqli_query($con,"SELECT * FROM permohonan_surat ORDER BY created_at DESC");
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Halaman</title>

<?php include 'includes/header.php'; ?>
<!-- DataTables -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>


<div class="container mt-4">

<div class="card shadow">
<div class="card-header bg-primary text-white">
    <h5 class="mb-0">Daftar Permohonan Surat</h5>
</div>

<div class="card-body">

<div class="table-responsive">
<table id="tabelPermohonan" class="table table-bordered table-striped">
<thead class="table-dark text-center">
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Nama</th>
    <th>NIK</th>
    <th>Jenis Surat</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php $no=1; while($row=mysqli_fetch_assoc($query)): ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $row['kode_permohonan']; ?></td>
<td><?= $row['nama']; ?></td>
<td><?= $row['nik']; ?></td>
<td><?= $row['jenis_surat']; ?></td>

<td>
<?php
switch($row['status']){
    case 'Diajukan': echo '<span class="badge bg-warning">Diajukan</span>'; break;
    case 'Diproses': echo '<span class="badge bg-primary">Diproses</span>'; break;
    case 'Selesai': echo '<span class="badge bg-success">Selesai</span>'; break;
    case 'Tindak lanjut': echo '<span class="badge bg-danger">Tidak Lanjut</span>'; break;
}
?>
</td>

<td><?= date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>

<td>
<a href="permohonan_detail.php?id=<?= $row['id']; ?>" 
   class="btn btn-sm btn-info">Detail</a>

<a href="aksi/permohonan_hapus.php?id=<?= $row['id']; ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('Yakin ingin menghapus permohonan ini?')">
   Hapus
</a>
<?php if($row['status']=='Diajukan'): ?>
<a href="aksi/permohonan_status_update.php?id=<?= $row['id']; ?>&status=Diproses" 
   class="btn btn-sm btn-primary">Proses</a>

<a href="tindak_lanjut_permohonan_surat.php?id=<?= $row['id']; ?>" 
   class="btn btn-sm btn-danger">Tidak Lanjut</a>
<?php endif; ?>

<?php if($row['status']=='Diproses'): ?>
<a href="aksi/permohonan_status_update.php?id=<?= $row['id']; ?>&status=Selesai" 
   class="btn btn-sm btn-success">Selesai</a>
<?php endif; ?>

</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</div>
</div>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>


<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Export -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelPermohonan').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: 'Export Excel',
                className: 'btn btn-success'
            }
        ],
        pageLength: 10
    });
});
</script>

</body>
</html>
