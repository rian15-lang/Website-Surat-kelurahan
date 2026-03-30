<?php
include '../includes/auth.php';

include '../config/database.php';
$query = mysqli_query($con,"SELECT * FROM aspirasi_warga ORDER BY created_at DESC");
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Aspirasi</title>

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
<div class="card-header bg-success text-white">
    <h5 class="mb-0">Data Aspirasi Masyarakat</h5>
</div>

<div class="card-body">

<div class="table-responsive">
<table id="tabelAspirasi" class="table table-bordered table-striped">
<thead class="table-dark text-center">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Isi Aspirasi</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php 
$no=1;
while($row=mysqli_fetch_assoc($query)): 
?>
<tr>
<td><?= $no++; ?></td>
<td><?= htmlspecialchars($row['nama']); ?></td>

<td>
<?= substr(strip_tags($row['isi']),0,80); ?>...
</td>

<td><?= date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>

<td class="text-center">
<a href="aspirasi_detail.php?id=<?= $row['id']; ?>" 
   class="btn btn-sm btn-info">
   Detail
</a>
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

<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelAspirasi').DataTable({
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
