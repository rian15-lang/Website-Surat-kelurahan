<?php
include '../config/database.php';
include '../includes/auth.php';

?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Pengguna</title>

<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container my-4">

<?php if(isset($_GET['import'])): ?>
<div class="alert alert-success">
  Import selesai.<br>
  Berhasil: <b><?= $_GET['berhasil'] ?></b><br>
  Duplikat (dilewati): <b><?= $_GET['duplikat'] ?></b>
</div>
<?php endif; ?>


  <div class="d-flex justify-content-between mb-3">
  <h4>👤 Data Pengguna</h4>
  <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle"></i> Tambah Pengguna
  </button>
</div>


<table id="tablePengguna" class="table table-bordered table-hover align-middle">
<thead class="table-success">
<tr>
  <th>No</th>
  <th>Nama</th>
  <th>Username</th>
  <th>Email</th>
  <th>Level</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$no=1;
$id_desa = $_SESSION['admin']['id_desa'];
$q=mysqli_query($con,"SELECT * FROM pengguna WHERE id_desa='$id_desa'");
while($r=mysqli_fetch_assoc($q)):
?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $r['nama'] ?></td>
  <td><?= $r['username'] ?></td>
  <td><?= $r['email'] ?></td>
  <td><span class="badge bg-info"><?= $r['level'] ?></span></td>
  <td>
    <span class="badge <?= $r['status']=='aktif'?'bg-success':'bg-secondary' ?>">
      <?= $r['status'] ?>
    </span>
  </td>
  <td>
    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $r['id'] ?>">
      <i class="bi bi-pencil"></i>
    </button>
    <a href="aksi/pengguna_hapus.php?id=<?= $r['id'] ?>"
       onclick="return confirm('Hapus pengguna?')"
       class="btn btn-danger btn-sm">
      <i class="bi bi-trash"></i>
    </a>
  </td>
</tr>
<div class="modal fade" id="modalEdit<?= $r['id'] ?>">
<div class="modal-dialog">
<div class="modal-content">
<form method="post" action="aksi/pengguna_update.php">

<div class="modal-header bg-warning text-dark">
<h5>Edit Pengguna</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="id" value="<?= $r['id'] ?>">
<input type="hidden" name="id_desa" value="<?= $_SESSION['admin']['id_desa'] ?>">

<label>Nama</label>
<input type="text" name="nama" class="form-control mb-2"
       value="<?= htmlspecialchars($r['nama']) ?>" required>

<label>Username</label>
<input type="text" name="username" class="form-control mb-2"
       value="<?= htmlspecialchars($r['username']) ?>" required>

<label>Email</label>
<input type="email" name="email" class="form-control mb-2"
       value="<?= htmlspecialchars($r['email']) ?>" required>

<label>Password <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
<input type="password" name="password" class="form-control mb-2">

<label>Level</label>
<select name="level" class="form-select mb-2">
  <option value="admin"   <?= $r['level']=='admin'?'selected':'' ?>>Admin</option>
  <option value="operator"<?= $r['level']=='operator'?'selected':'' ?>>Operator</option>
  <option value="sekdes"  <?= $r['level']=='sekdes'?'selected':'' ?>>Sekdes</option>
  <option value="kades"   <?= $r['level']=='kades'?'selected':'' ?>>Kades</option>
</select>

<label>Status</label>
<select name="status" class="form-select">
  <option value="aktif" <?= $r['status']=='aktif'?'selected':'' ?>>Aktif</option>
  <option value="nonaktif" <?= $r['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
</select>

</div>

<div class="modal-footer">
<button class="btn btn-warning">
  <i class="bi bi-save"></i> Update
</button>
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
<form method="post" action="aksi/pengguna_simpan.php">

<div class="modal-header bg-success text-white">
<h5>Tambah Pengguna</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id_desa" value="<?= $_SESSION['admin']['id_desa'] ?>">

<label>Nama</label>
<input type="text" name="nama" class="form-control mb-2" required>

<label>Username</label>
<input type="text" name="username" class="form-control mb-2" required>

<label>Email</label>
<input type="email" name="email" class="form-control mb-2" required>

<label>Password</label>
<input type="password" name="password" class="form-control mb-2" required>

<label>Level</label>
<select name="level" class="form-select mb-2">
  <option value="admin">Admin</option>
  <option value="operator">Operator</option>
  <option value="sekdes">Sekdes</option>
  <option value="kades">Kades</option>

</select>

<label>Status</label>
<select name="status" class="form-select">
  <option value="aktif">Aktif</option>
  <option value="nonaktif">Nonaktif</option>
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