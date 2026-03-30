<?php
include '../config/database.php';
include '../includes/auth.php';

$id_desa = $_SESSION['admin']['id_desa'];

$data = mysqli_query($con,"
  SELECT * FROM download 
  WHERE id_desa='$id_desa'
  ORDER BY created_at DESC
");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Download File</title>
<?php include 'includes/header.php'; ?>
</head>
<body>

<div class="d-flex">
<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">
<?php include 'includes/topbar.php'; ?>

<div class="container my-4">

<div class="d-flex justify-content-between mb-3">
  <h4>📥 Download File</h4>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-upload"></i> Upload File
  </button>
</div>

<table class="table table-bordered table-striped">
<thead class="table-light">
<tr>
  <th>No</th>
  <th>Judul</th>
  <th>File</th>
  <th>Ukuran</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($r['judul']) ?></td>
  <td><?= $r['file'] ?></td>
  <td><?= round($r['ukuran']/1024,2) ?> KB</td>
  <td>
    <a href="aksi/download_hapus.php?id=<?= $r['id'] ?>"
       onclick="return confirm('Hapus file?')"
       class="btn btn-danger btn-sm">
       Hapus
    </a>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>
</div>

<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<div class="modal-content">

<form method="post" enctype="multipart/form-data" action="aksi/download_simpan.php">

<div class="modal-header bg-primary text-white">
<h5>Upload File</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id_desa" value="<?= $id_desa ?>">
<label>Kategori</label>
<select name="id_kategori" class="form-select mb-2" required>
<?php
$kat = mysqli_query($con,"SELECT * FROM download_kategori WHERE id_desa='$id_desa'");
while($k=mysqli_fetch_assoc($kat)):
?>
<option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
<?php endwhile; ?>
</select>

<label>Judul</label>
<input type="text" name="judul" class="form-control mb-2" required>

<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-2"></textarea>

<label>File</label>
<input type="file" name="file" class="form-control" required>
<small class="text-muted">
PDF, DOC, DOCX, XLS, ZIP (Max 5MB)
</small>
</div>

<div class="modal-footer">
<button class="btn btn-primary">Upload</button>
</div>

</form>

</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
