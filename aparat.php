<?php
include '../config/database.php';
include '../includes/auth.php';

$id_desa = $_SESSION['admin']['id_desa'] ?? 1;


// ===== SEARCH =====
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// ===== PAGINATION =====
$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = ($page < 1) ? 1 : $page;
$start = ($page - 1) * $limit;

// ===== QUERY =====
$where = "id_desa='$id_desa'";
if($q){
  $where .= " AND (nama LIKE '%$q%' OR jabatan LIKE '%$q%')";
}

$total = mysqli_num_rows(mysqli_query($con,
  "SELECT id FROM aparat_desa WHERE $where"
));
$pages = ceil($total / $limit);

$data = mysqli_query($con,"
  SELECT * FROM aparat_desa
  WHERE $where
  ORDER BY id DESC
  LIMIT $start,$limit
");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aparat Desa</title>
<?php include 'includes/header.php'; ?>
</head>
<body>

<div class="d-flex">
<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">
<?php include 'includes/topbar.php'; ?>

<div class="container my-4">

<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3">
    <h4>👮 Aparat Desa</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
      + Tambah Aparat
    </button>
  </div>
<form class="mb-3">
  <div class="input-group">
    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
           class="form-control" placeholder="Cari nama / jabatan">
    <button class="btn btn-secondary">Cari</button>
  </div>
</form>
  <table class="table table-bordered table-striped align-middle">
<thead>
<tr>
  <th width="50">No</th>
  <th>Foto</th>
  <th>Nama</th>
  <th>Jabatan</th>
  <th width="150">Aksi</th>
</tr>
</thead>
<tbody>
<?php
$no = $start + 1;
while($row=mysqli_fetch_assoc($data)):
?>
<tr>
  <td><?= $no++ ?></td>
  <td>
    <?php if($row['foto']): ?>
      <img src="../assets/img/aparat/<?= $row['foto'] ?>" width="40">
    <?php else: ?>-<?php endif ?>
  </td>
  <td><?= htmlspecialchars($row['nama']) ?></td>
  <td><?= htmlspecialchars($row['jabatan']) ?></td>
  <td>
    <button class="btn btn-warning btn-sm btn-edit"
  data-id="<?= $row['id'] ?>"
  data-nama="<?= htmlspecialchars($row['nama']) ?>"
  data-jabatan="<?= htmlspecialchars($row['jabatan']) ?>"
  data-foto="<?= $row['foto'] ?>"
  data-bs-toggle="modal"
  data-bs-target="#modalEdit">
  Edit
</button>


    <a href="aksi/aparat_hapus.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Hapus data?')"
       class="btn btn-danger btn-sm">
       Hapus
    </a>
  </td>
</tr>

<?php endwhile ?>
</tbody>
</table>

<!-- PAGINATION -->
<nav>
<ul class="pagination">
<?php for($i=1;$i<=$pages;$i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
  <a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($q) ?>">
    <?= $i ?>
  </a>
</li>
<?php endfor ?>
</ul>
</nav>

</div>
<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<form method="post" action="aksi/aparat_update.php"
      enctype="multipart/form-data"
      class="modal-content">

<div class="modal-header">
  <h5 class="modal-title">Edit Aparat</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
  <input type="hidden" name="id" id="edit_id">
  <input type="hidden" name="foto_lama" id="edit_foto_lama">

  <div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" id="edit_nama"
           class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Jabatan</label>
    <input type="text" name="jabatan" id="edit_jabatan"
           class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Ganti Foto (opsional)</label>
    <input type="file" name="foto" class="form-control" accept="image/*">
  </div>
</div>

<div class="modal-footer">
  <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
  <button class="btn btn-primary" name="update">Update</button>
</div>

</form>
</div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<form method="post" action="aksi/aparat_simpan.php" enctype="multipart/form-data" class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title">Tambah Aparat</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
  </div>
  <div class="modal-body">

    <input type="hidden" name="id_desa" value="<?= $id_desa ?>">

    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Jabatan</label>
      <input type="text" name="jabatan" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Foto</label>
      <input type="file" name="foto" class="form-control" accept="image/*" required>
      <small class="text-muted">JPG / PNG | Max 2MB</small>
    </div>

  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary" name="simpan">Simpan</button>
  </div>
</form>
</div>
</div>

</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
<script>
document.querySelectorAll('.btn-edit').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('edit_id').value        = btn.dataset.id;
    document.getElementById('edit_nama').value      = btn.dataset.nama;
    document.getElementById('edit_jabatan').value   = btn.dataset.jabatan;
    document.getElementById('edit_foto_lama').value = btn.dataset.foto;
  });
});
</script>

</body>
</html>
