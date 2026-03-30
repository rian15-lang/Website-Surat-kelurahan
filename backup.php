<?php
include '../includes/auth.php';
include "../config/database.php";


$backupDir = __DIR__."/assets/backup/";

$query = mysqli_query($con,"SELECT * FROM backup_log ORDER BY created_at DESC");

?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Backup & Restore</title>

<?php include 'includes/header.php'; ?>
</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>


<div class="container mt-4">
<h3>Backup & Restore Database</h3>

<a href="aksi/backup_process.php" class="btn btn-success mb-3">
    📥 Backup Database
</a>

<hr>

<h5>Restore Database</h5>
<form action="aksi/restore_process.php" method="post" enctype="multipart/form-data">
    <input type="file" name="file" required class="form-control mb-2">
    <button type="submit" class="btn btn-danger">
        🔄 Restore Database
    </button>
</form>

<hr>

<h5>Riwayat Backup</h5>
<table class="table table-bordered">
<tr>
    <th>File</th>
    <th>Ukuran</th>
    <th>Tanggal</th>
    <th>Aksi</th>
    <th>Opsi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)): ?>
<tr>
    <td><?= $row['filename']; ?></td>
    <td><?= round($row['size']/1024,2); ?> KB</td>
    <td><?= date("d-m-Y H:i", strtotime($row['created_at'])); ?></td>
     <td><?= $row['aksi']; ?></td>
    <td>
        <a href="../assets/backup/<?= $row['filename']; ?>" 
           class="btn btn-sm btn-primary">
           Download
        </a>

        <a href="aksi/backup_delete.php?id=<?= $row['id']; ?>" 
           onclick="return confirm('Hapus backup ini?')" 
           class="btn btn-sm btn-danger">
           Hapus
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>