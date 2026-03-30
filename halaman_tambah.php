<?php
include '../includes/auth.php';
include '../config/database.php';

if(isset($_POST['simpan'])){
    $judul = mysqli_real_escape_string($con, $_POST['judul']);
    $konten = mysqli_real_escape_string($con, $_POST['konten']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['judul']))); // Slug dari judul

    // Simpan halaman ke database
    mysqli_query($con, "INSERT INTO halaman (slug, judul, konten) VALUES ('$slug', '$judul', '$konten')");
    header("Location: halaman.php"); // Redirect ke halaman list setelah berhasil
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Halaman</title>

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
    <h4>Tambah Halaman Statis</h4>

    <form method="POST">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Halaman</label>
            <input type="text" class="form-control" id="judul" name="judul" required>
        </div>

        <div class="mb-3">
            <label for="konten" class="form-label">Konten Halaman</label>
            <textarea id="konten" name="konten" rows="8" required></textarea>
        </div>

        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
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
