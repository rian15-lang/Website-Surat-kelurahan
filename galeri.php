<?php
include '../config/database.php';
include '../includes/auth.php';

$id_desa = $_SESSION['admin']['id_desa'];

$album = mysqli_query($con,"
  SELECT * FROM album 
  WHERE id_desa='$id_desa'
  ORDER BY nama_album ASC
");

$galeri = mysqli_query($con,"
  SELECT g.*, a.nama_album
  FROM galeri g
  JOIN album a ON g.id_album=a.id
  WHERE a.id_desa='$id_desa'
  ORDER BY g.created_at DESC
");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Galeri</title>

<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<style type="text/css">
  <style>
.crop-wrapper {
  width: 100%;
}

.crop-container {
  width: 100%;
  height: 360px;
  background: #f1f3f5;
  border: 1px dashed #adb5bd;
  border-radius: 6px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

.crop-preview {
  max-width: 100%;
  max-height: 100%;
  display: block;
}
</style>

</style>
</head>

<body>

<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container my-4">


<div class="d-flex justify-content-between mb-3">
  <h4>🖼️ Galeri Desa</h4>
  <div>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAlbum">
      <i class="bi bi-folder-plus"></i> Album
    </button>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUpload">
      <i class="bi bi-image"></i> Upload Foto
    </button>
  </div>
</div>


<div class="row">
<?php while($g=mysqli_fetch_assoc($galeri)): ?>
  <div class="col-md-3 mb-3">
    <div class="card shadow-sm">
      <img src="../assets/img/galeri/<?= $g['foto'] ?>" class="card-img-top" style="height:180px;object-fit:cover">
      <div class="card-body p-2">
        <small class="text-muted"><?= $g['nama_album'] ?></small>
        <h6 class="mb-1"><?= $g['judul'] ?></h6>
        <a href="aksi/galeri_hapus.php?id=<?= $g['id'] ?>"
           onclick="return confirm('Hapus foto?')"
           class="btn btn-danger btn-sm w-100">
           Hapus
        </a>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>


<div class="modal fade" id="modalAlbum">
<div class="modal-dialog">
<div class="modal-content">
<form method="post" action="aksi/album_simpan.php">

<div class="modal-header bg-success text-white">
<h5>Tambah Album</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id_desa" value="<?= $id_desa ?>">

<label>Nama Album</label>
<input type="text" name="nama_album" class="form-control mb-2" required>

<label>Keterangan</label>
<textarea name="keterangan" class="form-control"></textarea>
</div>

<div class="modal-footer">
<button class="btn btn-success">Simpan</button>
</div>

</form>
</div>
</div>
</div>



<div class="modal fade" id="modalUpload">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<form id="formUpload" method="post" action="aksi/galeri_upload.php">


<div class="modal-header bg-primary text-white">
<h5>Upload Foto</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label>Album</label>
<select name="id_album" class="form-select mb-2" required>
<?php mysqli_data_seek($album,0); while($a=mysqli_fetch_assoc($album)): ?>
<option value="<?= $a['id'] ?>"><?= $a['nama_album'] ?></option>
<?php endwhile; ?>
</select>

<label>Judul Foto</label>
<input type="text" name="judul" class="form-control mb-2">
<input type="file" id="fotoInput" accept="image/*" class="form-control mb-2" required>
<input type="hidden" name="foto_crop" id="fotoCrop">

<div class="crop-wrapper mt-3">
  <div class="crop-container">
    <img id="preview" class="crop-preview d-none">
  </div>
</div>


</div>

<div class="modal-footer">
<button class="btn btn-primary">Upload</button>
</div>

</form>

</div>
</div>
</div>
</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
<!-- Bootstrap 5 -->


<!-- CropperJS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<script>
let cropper;
const input = document.getElementById('fotoInput');
const preview = document.getElementById('preview');
const fotoCrop = document.getElementById('fotoCrop');
const form = document.getElementById('formUpload');

if (form) {

  input.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    if (!file.type.match(/^image\/(jpeg|png|jpg)$/)) {
      alert('File harus JPG atau PNG');
      input.value = '';
      return;
    }

    const reader = new FileReader();
    reader.onload = function () {
      preview.src = reader.result;
      preview.style.display = 'block';

      if (cropper) cropper.destroy();
      cropper = new Cropper(preview, {
        aspectRatio: 16 / 9,
        viewMode: 1,
        autoCropArea: 1
      });
    };
    reader.readAsDataURL(file);
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    if (!cropper) {
      alert('Pilih dan crop foto terlebih dahulu');
      return;
    }

    const canvas = cropper.getCroppedCanvas({
      width: 400,
      height: 260,
      imageSmoothingQuality: 'high'
    });

    if (!canvas) {
      alert('Gagal crop gambar');
      return;
    }

    fotoCrop.value = canvas.toDataURL('image/jpeg', 0.9);

    // SUBMIT SETELAH BASE64 ADA
    this.submit();
  });

}
</script>
</body>
</html>