<?php
include '../config/database.php';
include '../includes/auth.php';

$id_desa = $_SESSION['admin']['id_desa'];
$q = mysqli_query($con,"SELECT * FROM agenda WHERE id_desa='$id_desa' ORDER BY tanggal DESC");
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Agenda</title>

<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container my-4">

<div class="d-flex justify-content-between mb-3">
  <h4>📅 Agenda Desa</h4>
  <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle"></i> Tambah Agenda
  </button>
</div>


<table class="table table-bordered table-striped">
<thead class="table-success text-center">
<tr>
  <th>No</th>
  <th>Judul</th>
  <th>Tanggal</th>
  <th>Jam</th>
  <th>Lokasi</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($q)): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($r['judul']) ?></td>
  <td><?= date('d-m-Y',strtotime($r['tanggal'])) ?></td>
  <td><?= substr($r['jam'],0,5) ?></td>
  <td><?= $r['lokasi'] ?></td>
  <td>
    <span class="badge bg-<?= $r['status']=='publish'?'success':'secondary' ?>">
      <?= $r['status'] ?>
    </span>
  </td>
  <td class="text-center">
    <button class="btn btn-warning btn-sm"
      data-bs-toggle="modal"
      data-bs-target="#modalEdit<?= $r['id'] ?>">
      <i class="bi bi-pencil"></i>
    </button>
    <a href="aksi/agenda_hapus.php?id=<?= $r['id'] ?>"
       onclick="return confirm('Hapus agenda ini?')"
       class="btn btn-danger btn-sm">
       <i class="bi bi-trash"></i>
    </a>
  </td>
</tr>

<div class="modal fade" id="modalEdit<?= $r['id'] ?>">
<div class="modal-dialog">
<div class="modal-content">
<form method="post" action="aksi/agenda_update.php">

<div class="modal-header bg-warning">
<h5>Edit Agenda</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id" value="<?= $r['id'] ?>">

<label>Judul</label>
<input type="text" name="judul" class="form-control mb-2" value="<?= $r['judul'] ?>" required>

<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-2"><?= $r['deskripsi'] ?></textarea>

<label>Lokasi</label>
<input type="text" name="lokasi" class="form-control mb-2" value="<?= $r['lokasi'] ?>">

<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control mb-2" value="<?= $r['tanggal'] ?>">

<label>Jam</label>
<input type="time" name="jam" class="form-control mb-2" value="<?= $r['jam'] ?>">

<label>Status</label>
<select name="status" class="form-select">
<option value="publish" <?= $r['status']=='publish'?'selected':'' ?>>Publish</option>
<option value="draft" <?= $r['status']=='draft'?'selected':'' ?>>Draft</option>
</select>
</div>

<div class="modal-footer">
<button class="btn btn-warning">Update</button>
</div>

</form>
</div>
</div>
</div>

<?php endwhile; ?>
</tbody>
</table>


<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<div class="modal-content">
<form method="post" action="aksi/agenda_simpan.php">

<div class="modal-header bg-success text-white">
<h5>Tambah Agenda</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id_desa" value="<?= $_SESSION['admin']['id_desa'] ?>">

<label>Judul</label>
<input type="text" name="judul" class="form-control mb-2" required>

<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-2"></textarea>

<label>Lokasi</label>
<input type="text" name="lokasi" class="form-control mb-2">

<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control mb-2" required>

<label>Jam</label>
<input type="time" name="jam" class="form-control mb-2">

<label>Status</label>
<select name="status" class="form-select">
  <option value="publish">Publish</option>
  <option value="draft">Draft</option>
</select>
</div>

<div class="modal-footer">
<button class="btn btn-success">Simpan</button>
</div>

</form>
</div>
</div>
</div>

</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function(){
  $('#tablePenduduk').DataTable({
    pageLength: 5,
    lengthMenu: [5,10,25,50],
    responsive: true,
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_ data",
      info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
      paginate: {
        next: "›",
        previous: "‹"
      }
    }
  });
});
</script>

</body>
</html>