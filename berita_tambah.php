<?php
include '../config/database.php';
include '../includes/auth.php';
include '../includes/functions.php';

if (isset($_POST['simpan'])) {

  // =====================
  // VALIDASI INPUT
  // =====================
  $judul = trim($_POST['judul']);
  $slug  = slug($judul);
  $isi = cleanHtml($_POST['isi']);
  $kat   = (int) $_POST['kategori'];
  $st    = $_POST['status'];

  if ($judul == '' || $isi == '') {
    die('Judul dan isi tidak boleh kosong');
  }

  // =====================
  // VALIDASI UPLOAD GAMBAR
  // =====================
 $gambar = null;

if (!empty($_FILES['gambar']['name'])) {

  $allowed = ['jpg','jpeg','png','webp'];
  $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

  if (!in_array($ext, $allowed)) {
    die('Format gambar tidak diizinkan');
  }

  if ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
    die('Ukuran maksimal 3MB');
  }

  $gambar = time().'_'.uniqid().'.'.$ext;
  $path   = "../assets/img/berita/".$gambar;

  resizeImage($_FILES['gambar']['tmp_name'], $path);
}


  // =====================
  // SIMPAN KE DATABASE
  // =====================
  $stmt = mysqli_prepare(
    $con,
    "INSERT INTO berita (judul, slug, isi, gambar, kategori_id, status)
     VALUES (?, ?, ?, ?, ?, ?)"
  );

  mysqli_stmt_bind_param(
    $stmt,
    "ssssis",
    $judul,
    $slug,
    $isi,
    $gambar,
    $kat,
    $st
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
  <title>Tambah Berita</title>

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
        <div class="container col-md-12">
          <div class="card shadow">
            <div class="card-body">
              <h4>Tambah Berita</h4>
              <form method="post" enctype="multipart/form-data">
                <input name="judul" class="form-control mb-2" placeholder="Judul" required>
                <select name="kategori" class="form-control mb-2">
                  <?php
                  $q = mysqli_query($con,"SELECT * FROM kategori ORDER BY id DESC");
                $no=1; while($r=mysqli_fetch_assoc($q)){ ?>
                  <option value="<?php echo $r['id']; ?>"><?php echo $r['nama_kategori']; ?></option>
                <?php } ?>
                </select>

                <textarea name="isi" id="editor"></textarea>


                <input type="file" name="gambar" id="gambar" class="form-control my-2" accept="image/*">

<img id="preview" src="" class="img-fluid rounded shadow d-none mt-2" style="max-height:200px;">

                <select name="status" class="form-control mb-3">
                  <option value="publish">Publish</option>
                  <option value="draft">Draft</option>
                </select>

                <button name="simpan" class="btn btn-success">Simpan</button>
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