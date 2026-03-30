<?php
include '../config/database.php';
include '../includes/auth.php';
include '../includes/functions.php';

/* =====================
   AMBIL ID BERITA
===================== */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
  die('ID tidak valid');
}

/* =====================
   AMBIL DATA BERITA
===================== */
$data = mysqli_fetch_assoc(mysqli_query(
  $con,
  "SELECT * FROM berita WHERE id='$id' LIMIT 1"
));

if (!$data) {
  die('Data berita tidak ditemukan');
}

/* =====================
   PROSES UPDATE
===================== */
if (isset($_POST['simpan'])) {

  $judul = trim($_POST['judul']);
  $slug  = slug($judul);
  $isi   = cleanHtml($_POST['isi']);
  $kat   = (int)$_POST['kategori'];
  $st    = $_POST['status'];

  if ($judul == '' || $isi == '') {
    die('Judul dan isi tidak boleh kosong');
  }

  /* =====================
     UPLOAD GAMBAR (OPSIONAL)
  ===================== */
  $gambar = $data['gambar'];

  if (!empty($_FILES['gambar']['name'])) {

    $allowed = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
      die('Format gambar tidak diizinkan');
    }

    if ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
      die('Ukuran maksimal 3MB');
    }

    // hapus gambar lama
    if ($gambar && file_exists("../assets/img/berita/".$gambar)) {
      unlink("../assets/img/berita/".$gambar);
    }

    $gambar = time().'_'.uniqid().'.'.$ext;
    $path   = "../assets/img/berita/".$gambar;

    resizeImage($_FILES['gambar']['tmp_name'], $path);
  }

  /* =====================
     UPDATE DATABASE
  ===================== */
  $stmt = mysqli_prepare(
    $con,
    "UPDATE berita SET 
      judul=?, slug=?, isi=?, gambar=?, kategori_id=?, status=? 
     WHERE id=?"
  );

  mysqli_stmt_bind_param(
    $stmt,
    "ssssisi",
    $judul,
    $slug,
    $isi,
    $gambar,
    $kat,
    $st,
    $id
  );

  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  $_SESSION['success'] = true;
  header("Location: berita.php");
  exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Berita</title>

  <?php include 'includes/header.php'; ?>
</head>

<body>

<div class="d-flex">

  <?php include 'includes/sidebar.php'; ?>

  <div class="main w-100">

          <!-- TOPBAR -->
<?php include 'includes/topbar.php'; ?>
<!--CONTENT-->
    <div class="container-fluid p-4">
      <div class="container col-md-12">
        <div class="card shadow">
          <div class="card-body">

            <h4>Edit Berita</h4>

            <form method="post" enctype="multipart/form-data">

              <input type="text" name="judul"
                     class="form-control mb-2"
                     value="<?= htmlspecialchars($data['judul']) ?>"
                     required>

              <select name="kategori" class="form-control mb-2">
                <?php
                $q = mysqli_query($con,"SELECT * FROM kategori ORDER BY id DESC");
                while($r=mysqli_fetch_assoc($q)){ ?>
                  <option value="<?= $r['id']; ?>"
                    <?= $r['id']==$data['kategori_id']?'selected':'' ?>>
                    <?= $r['nama_kategori']; ?>
                  </option>
                <?php } ?>
              </select>

              <textarea name="isi" id="editor">
<?= htmlspecialchars($data['isi']) ?>
              </textarea>

              <?php if($data['gambar']){ ?>
                <img src="../assets/img/berita/<?= $data['gambar']; ?>"
                     class="img-fluid rounded shadow mt-2"
                     style="max-height:200px;">
              <?php } ?>

              <input type="file" name="gambar" id="gambar"
                     class="form-control my-2" accept="image/*">

              <img id="preview"
                   class="img-fluid rounded shadow d-none mt-2"
                   style="max-height:200px;">

              <select name="status" class="form-control mb-3">
                <option value="publish" <?= $data['status']=='publish'?'selected':'' ?>>Publish</option>
                <option value="draft" <?= $data['status']=='draft'?'selected':'' ?>>Draft</option>
              </select>

              <button name="simpan" class="btn btn-success">
                Update
              </button>

              <a href="berita.php" class="btn btn-secondary">
                Kembali
              </a>

            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="../assets/tinymce/tinymce.min.js"></script>

<script>
tinymce.init({
  selector: '#editor',
  height: 500,
  menubar: true,
  branding: false,
  promotion: false,
  plugins: [
    'advlist', 'autolink', 'lists', 'link', 'image',
    'charmap', 'preview', 'anchor', 'searchreplace',
    'visualblocks', 'code', 'fullscreen',
    'insertdatetime', 'media', 'table',
    'help', 'wordcount'
  ],
  toolbar: `
    undo redo | blocks |
    bold italic underline |
    alignleft aligncenter alignright alignjustify |
    bullist numlist outdent indent |
    table | image media link |
    code fullscreen
  `,
  convert_urls: false
});
</script>


<script>
document.getElementById('gambar').addEventListener('change', function(e){
  const file = e.target.files[0];
  if(!file) return;

  const reader = new FileReader();
  reader.onload = function(e){
    const img = document.getElementById('preview');
    img.src = e.target.result;
    img.classList.remove('d-none');
  }
  reader.readAsDataURL(file);
});
</script>

</body>
</html>
