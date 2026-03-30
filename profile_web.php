<?php
// profile_web.php (Multi Desa + Validasi Upload)
include '../config/database.php';
include '../includes/auth.php';

$id_desa = $_SESSION['admin']['id_desa'];

// Ambil data profile per desa
$profile = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM profile_web WHERE id_desa='$id_desa' LIMIT 1"));

function uploadGambar($file, $folder, $allowed, $maxSize, $old = null){
  if(empty($file['name'])) return $old;

  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if(!in_array($ext, $allowed)) die('Tipe file tidak diizinkan');
  if($file['size'] > $maxSize) die('Ukuran file terlalu besar');

  $nama = time().'_'.uniqid().'.'.$ext;
  move_uploaded_file($file['tmp_name'], $folder.$nama);
  return $nama;
}

if(isset($_POST['simpan'])){
  $nama_web  = $_POST['nama_web'];
  $tagline   = $_POST['tagline'];
  $deskripsi = $_POST['deskripsi'];
  $alamat    = $_POST['alamat'];
  $email     = $_POST['email'];
  $telp      = $_POST['telp'];
  $fb        = $_POST['facebook'];
  $ig        = $_POST['instagram'];
  $yt        = $_POST['youtube'];

  $logo = uploadGambar($_FILES['logo'], '../assets/img/', ['png','jpg','jpeg'], 2*1024*1024, $profile['logo'] ?? null);
  $favicon = uploadGambar($_FILES['favicon'], '../assets/img/', ['png','ico'], 1*1024*1024, $profile['favicon'] ?? null);

  if($profile){
    mysqli_query($con,"UPDATE profile_web SET
      nama_web='$nama_web', tagline='$tagline', deskripsi='$deskripsi', alamat='$alamat',
      email='$email', telp='$telp', facebook='$fb', instagram='$ig', youtube='$yt',
      logo='$logo', favicon='$favicon'
      WHERE id_desa='$id_desa'
      ");
  }else{
    mysqli_query($con,"INSERT INTO profile_web SET
      id_desa='$id_desa', nama_web='$nama_web', tagline='$tagline', deskripsi='$deskripsi', alamat='$alamat',
      email='$email', telp='$telp', facebook='$fb', instagram='$ig', youtube='$yt',
      logo='$logo', favicon='$favicon'
      ");
  }

  header('Location: profile_web.php?success=1');
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile Website Desa</title>

  <?php include 'includes/header.php'; ?>
</head>
<body>
  <div class="d-flex">
    <!-- SIDEBAR -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- MAIN -->
    <div class="main w-100">

    <?php include 'includes/topbar.php'; ?>

    <div class="container-fluid p-4">
      <div class="card border-0 shadow">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0"><i class="bi bi-globe"></i> Profile Website Desa</h5>
        </div>
        <div class="card-body">

          <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">Profile website berhasil disimpan</div>
          <?php endif; ?>

          <form method="post" enctype="multipart/form-data">
            <div class="row g-3">

              <!-- Identitas Website -->
              <div class="col-md-6">
                <label class="form-label">Nama Website</label>
                <input type="text" name="nama_web" class="form-control" required value="<?= $profile['nama_web'] ?? '' ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Tagline</label>
                <input type="text" name="tagline" class="form-control" value="<?= $profile['tagline'] ?? '' ?>">
              </div>
              <div class="col-12">
                <label class="form-label">Deskripsi Website</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= $profile['deskripsi'] ?? '' ?></textarea>
              </div>

              <!-- Kontak -->
              <div class="col-12">
                <label class="form-label">Alamat Kantor Desa</label>
                <textarea name="alamat" class="form-control" rows="2"><?= $profile['alamat'] ?? '' ?></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= $profile['email'] ?? '' ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="telp" class="form-control" value="<?= $profile['telp'] ?? '' ?>">
              </div>

              <hr class="my-3">
              <h6 class="text-success">Sosial Media</h6>

              <div class="col-md-4">
                <label class="form-label">Facebook</label>
                <input type="url" name="facebook" class="form-control" value="<?= $profile['facebook'] ?? '' ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Instagram</label>
                <input type="url" name="instagram" class="form-control" value="<?= $profile['instagram'] ?? '' ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">YouTube</label>
                <input type="url" name="youtube" class="form-control" value="<?= $profile['youtube'] ?? '' ?>">
              </div>

              <hr class="my-3">
              <h6 class="text-success">Branding Website</h6>

              <div class="col-md-6">
                <label class="form-label">Logo Website</label>
                <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg">
                <small class="text-muted">PNG / JPG (Max 2MB)</small>
                <?php if(!empty($profile['logo'])): ?>
                  <div class="mt-2">
                    <img src="../assets/img/<?= $profile['logo'] ?>" height="80" class="img-thumbnail">
                  </div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label">Favicon</label>
                <input type="file" name="favicon" class="form-control" accept="image/png,image/x-icon">
                <small class="text-muted">PNG / ICO (Max 1MB)</small>
                <?php if(!empty($profile['favicon'])): ?>
                  <div class="mt-2">
                    <img src="../assets/img/<?= $profile['favicon'] ?>" height="40" class="img-thumbnail">
                  </div>
                <?php endif; ?>
              </div>

            </div>

            <div class="mt-4 text-end">
              <button name="simpan" class="btn btn-success px-4">
                <i class="bi bi-save"></i> Simpan Profile
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
    <?php include 'includes/footer.php'; ?>
  </body>
  </html>
