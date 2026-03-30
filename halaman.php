<?php
include '../includes/auth.php';
include '../config/database.php';

$query = mysqli_query($con, "SELECT * FROM halaman ORDER BY created_at DESC");
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Halaman</title>

<?php include 'includes/header.php'; ?>
</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>


<div class="container mt-4">
    <h4>Daftar Halaman Statis</h4>

    <a href="halaman_tambah.php" class="btn btn-primary mb-3">Tambah Halaman</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Slug</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while ($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['judul'] ?></td>
                    <td><?= $row['slug'] ?></td>
                    <td>
                        <a href="halaman_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="aksi/halaman_hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
include 'includes/footer.php';
?>
</body>
</html>
