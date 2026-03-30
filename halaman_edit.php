<?php
include '../includes/auth.php';
include '../config/database.php';

if(!isset($_GET['id'])){
    header("Location: halaman.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data lama
$query = mysqli_query($con, "SELECT * FROM halaman WHERE id='$id'");
$data  = mysqli_fetch_assoc($query);

if(!$data){
    header("Location: halaman.php");
    exit;
}

// Proses update
if(isset($_POST['update'])){
    $judul  = mysqli_real_escape_string($con, $_POST['judul']);
    $konten = mysqli_real_escape_string($con, $_POST['konten']);
    $slug   = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['judul'])));

    mysqli_query($con, "UPDATE halaman 
                        SET slug='$slug', 
                            judul='$judul', 
                            konten='$konten' 
                        WHERE id='$id'");

    header("Location: halaman.php");
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Halaman</title>

<?php include 'includes/header.php'; ?>
<!-- Summernote Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">

</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container mt-4">
    <h4>Edit Halaman Statis</h4>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Judul Halaman</label>
            <input type="text" class="form-control" name="judul"
                   value="<?php echo htmlspecialchars($data['judul']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Konten Halaman</label>
            <textarea class="form-control" id="konten" name="konten" rows="8" required><?php echo htmlspecialchars($data['konten']); ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="halaman.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php
include 'includes/footer.php';
?>




<script src="../assets/tinymce/tinymce.min.js"></script>

<script>
tinymce.init({
  selector: '#konten',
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



</body>
</html>
