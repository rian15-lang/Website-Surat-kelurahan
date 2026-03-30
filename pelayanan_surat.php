<?php
include '../config/database.php';
include '../includes/auth.php';

$query = mysqli_query($con, "SELECT id, nama_surat, keterangan FROM template_surat ORDER BY nama_surat ASC");
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pilih Template Surat</title>

<?php include 'includes/header.php'; ?>

<style type="text/css">
  .template-card{
  transition: all .25s ease;
  border-radius: 14px;
}

.template-card:hover{
  transform: translateY(-4px);
  box-shadow: 1px 2px 4px rgba(0,0,0,.08);
}

</style>
</head>

<body>

<div class="d-flex">

<!-- SIDEBAR -->
<?php include 'includes/sidebar.php'; ?>

<!-- MAIN -->
<div class="main w-100">

<!-- TOPBAR -->
<?php include 'includes/topbar.php'; ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
      <i class="bi bi-file-earmark-text me-2 text-success"></i>
      Pilih Template Surat
    </h4>
  </div>

  <div class="card">
    <div class="card-body">
  
  <div class="row g-4">
    <?php while($row = mysqli_fetch_assoc($query)) : ?>
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm template-card">
          <div class="card-body d-flex flex-column">
            
            <div class="mb-3">
              <span class="badge bg-success-subtle text-success mb-2">
                Template Surat
              </span>
              <h5 class="fw-semibold mb-1">
                <?= htmlspecialchars($row['nama_surat']) ?>
              </h5>
              <p class="text-muted small mb-0">
                <?= htmlspecialchars($row['keterangan']) ?>
              </p>
            </div>

            <div class="mt-auto d-flex gap-2">
  
          <!-- Tombol Pilih -->
          <a href="buat_surat.php?id=<?= $row['id'] ?>" 
            class="btn btn-success w-50">
            <i class="bi bi-check-circle me-1"></i>
            Pilih
          </a>

          <!-- Tombol Hapus -->
          <a href="hapus_template.php?id=<?= $row['id'] ?>" 
            class="btn btn-danger w-50"
            onclick="return confirm('Yakin ingin menghapus template ini?')">
            <i class="bi bi-trash me-1"></i>
            Hapus
          </a>

        </div>

          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
</div>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
