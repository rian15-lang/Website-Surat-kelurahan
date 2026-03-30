<?php
include '../includes/auth.php';
include '../config/database.php';


/* Ambil data desa */
$data = mysqli_query($con, "SELECT * FROM desa ORDER BY id_desa DESC");
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Desa</title>

<?php include 'includes/header.php'; ?>

<style>
  .logo-desa{
    width:50px;
    height:50px;
    object-fit:contain;
    border-radius:6px;
    background:#f8f9fa;
    padding:3px;
  }
</style>
</head>

<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container my-4">

  <div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">
      <i class="bi bi-geo-alt me-2 text-success"></i> Data Desa
    </h4>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalDesa">
      <i class="bi bi-plus-circle"></i> Tambah Desa
    </button>
  </div>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Logo</th>
            <th>Nama Desa</th>
            <th>Kecamatan</th>
            <th>Kabupaten</th>
            <th>Provinsi</th>
            <th width="140">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while($r = mysqli_fetch_assoc($data)) : ?>
          <tr>
            <td>
              <?php if($r['logo']) : ?>
                <img src="../assets/img/<?= $r['logo'] ?>" class="logo-desa">
              <?php else : ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($r['nama_desa']) ?></td>
            <td><?= htmlspecialchars($r['kecamatan']) ?></td>
            <td><?= htmlspecialchars($r['kabupaten']) ?></td>
            <td><?= htmlspecialchars($r['provinsi']) ?></td>
            <td>
              <button class="btn btn-sm btn-warning editDesa"
                data-desa='<?= json_encode($r) ?>'>
                <i class="bi bi-pencil"></i>
              </button>
              <a href="aksi/desa_hapus.php?id=<?= $r['id_desa'] ?>"
                 onclick="return confirm('Hapus data desa?')"
                 class="btn btn-sm btn-danger">
                <i class="bi bi-trash"></i>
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

<!-- MODAL TAMBAH / EDIT -->
<div class="modal fade" id="modalDesa" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" action="aksi/desa_simpan.php" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Desa</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body row g-3">
          <input type="hidden" name="id_desa" id="id_desa">

          <div class="col-md-6">
            <label class="form-label">Nama Desa</label>
            <input type="text" name="nama_desa" id="nama_desa" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Kecamatan</label>
            <input type="text" name="kecamatan" id="kecamatan" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Kabupaten</label>
            <input type="text" name="kabupaten" id="kabupaten" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Provinsi</label>
            <input type="text" name="provinsi" id="provinsi" class="form-control">
          </div>

          <div class="col-md-12">
            <label class="form-label">Alamat Kantor</label>
            <textarea name="alamat_kantor" id="alamat_kantor" class="form-control"></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Jenis Desa</label>
            <input type="text" name="jenis_desa" id="jenis_desa" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Jenis Tingkat 2</label>
            <input type="text" name="jenis_tingkat2" id="jenis_tingkat2" class="form-control">
          </div>

          <div class="col-md-12">
            <label class="form-label">Logo Desa</label>
            <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg">
            <small class="text-muted">PNG/JPG maks 2MB</small>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-success" type="submit">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
document.addEventListener('click', function(e){
  const btn = e.target.closest('.editDesa');
  if(!btn) return;

  const d = JSON.parse(btn.dataset.desa);
  Object.keys(d).forEach(k=>{
    if(document.getElementById(k)){
      document.getElementById(k).value = d[k];
    }
  });

  new bootstrap.Modal(document.getElementById('modalDesa')).show();
});
</script>

</body>
</html>
