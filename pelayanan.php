<?php
include '../config/database.php';
include '../includes/auth.php';
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pelayanan Masyarakat Desa</title>

<?php include 'includes/header.php'; ?>
</head>

<body>

<div class="d-flex">

<!-- SIDEBAR -->
<?php include 'includes/sidebar.php'; ?>

<!-- MAIN -->
<div class="main w-100">

<!-- TOPBAR -->
<?php include 'includes/topbar.php'; ?>

<!-- CONTENT -->
<div class="container-fluid p-4">
  <h4 class="mb-4">Pelayanan Untuk Masyarakat</h4>
  <div class="row g-3">
    <!-- PERMOHONAN SURAT -->
    <div class="col-md-4 col-6">
      <div class="card shadow h-100">
        <div class="card-body text-center">
          <i class="bi bi-file-earmark-text fs-1 text-success"></i>
          <h6 class="mt-3">Pelayanan Surat</h6>
          <p class="text-muted small">
            Pelayanan surat desa
          </p>
          <a href="pelayanan_surat.php" class="btn btn-success btn-sm">
            Kelola
          </a>
        </div>
      </div>
    </div>

    <!-- PENGADUAN -->
    <div class="col-md-4 col-6">
      <div class="card shadow h-100">
        <div class="card-body text-center">
          <i class="bi bi-megaphone fs-1 text-danger"></i>
          <h6 class="mt-3">Pengaduan Masyarakat</h6>
          <p class="text-muted small">
            Laporan dan keluhan warga desa
          </p>
          <a href="pengaduan.php" class="btn btn-danger btn-sm">
            Lihat Pengaduan
          </a>
        </div>
      </div>
    </div>

    <!-- BANSOS -->
    <div class="col-md-4 col-6">
      <div class="card shadow h-100">
        <div class="card-body text-center">
          <i class="bi bi-cash-stack fs-1 text-warning"></i>
          <h6 class="mt-3">Usulan Bantuan Sosial</h6>
          <p class="text-muted small">
            Pengajuan dan verifikasi bantuan sosial
          </p>
          <a href="bansos.php" class="btn btn-warning btn-sm text-white">
            Kelola Bansos
          </a>
        </div>
      </div>
    </div>

    <!-- ADMINISTRASI -->
    <div class="col-md-4 col-6">
      <div class="card shadow h-100">
        <div class="card-body text-center">
          <i class="bi bi-clipboard-data fs-1 text-primary"></i>
          <h6 class="mt-3">Permohonan Surat</h6>
          <p class="text-muted small">
            Permohonan Surat
          </p>
          <a href="permohonan_surat.php" class="btn btn-primary btn-sm">
            Kelola
          </a>
        </div>
      </div>
    </div>

    <!-- ASPIRASI -->
    <div class="col-md-4 col-6">
      <div class="card shadow h-100">
        <div class="card-body text-center">
          <i class="bi bi-chat-dots fs-1 text-info"></i>
          <h6 class="mt-3">Aspirasi Warga</h6>
          <p class="text-muted small">
            Masukan dan saran dari masyarakat
          </p>
          <a href="aspirasi.php" class="btn btn-info btn-sm text-white">
            Lihat Aspirasi
          </a>
        </div>
      </div>
    </div>

    <!-- STATUS -->
    <div class="col-md-4 col-6">
      <div class="card shadow h-100">
        <div class="card-body text-center">
          <i class="bi bi-search fs-1 text-secondary"></i>
          <h6 class="mt-3">Cek Status Layanan</h6>
          <p class="text-muted small">
            Status permohonan dan pengaduan
          </p>
          <a href="status_layanan.php" class="btn btn-secondary btn-sm">
            Cek Status
          </a>
        </div>
      </div>
    </div>

  </div>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>



</body>
</html>
