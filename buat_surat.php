<?php
include '../config/database.php';
include '../includes/auth.php';

$id = $_GET['id'];
$id_desa = $_SESSION['admin']['id_desa'];

/* Ambil template */
$template = mysqli_fetch_assoc(mysqli_query($con,
  "SELECT * FROM template_surat WHERE id='$id'"
));

/* Ambil field dari {{ }} */
preg_match_all('/{{(.*?)}}/', $template['isi_template'], $matches);
$fields = $matches[1];

/* Ambil penandatangan */
$ttd = mysqli_query($con,
  "SELECT * FROM ttd WHERE id_desa=$id_desa ORDER BY penanda_tangan ASC"
);
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Buat Surat Desa</title>

<?php include 'includes/header.php'; ?>
</head>

<body>

<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container-fluid p-4">
<div class="container py-5 col-md-8">
<div class="card shadow">
<div class="card-body">

<h5><?= $template['nama_surat'] ?></h5>
<small>Nomor Surat Otomatis</small>
<hr>

<form method="post" action="print_out/surat.php?id=<?= $id ?>" target="_blank">

<?php foreach($fields as $f): ?>
  <div class="mb-3">
    <label class="form-label">
      <?= ucwords(str_replace('_',' ',$f)) ?>
    </label>

    <input 
      type="text"
      name="<?= $f ?>"
      class="form-control"
      required
    >
  </div>
<?php endforeach; ?>

<label>Penandatangan</label>
<select name="ttd_id" class="form-control mb-3" required>
  <option value="">-- Pilih Penandatangan --</option>
  <?php while($t = mysqli_fetch_assoc($ttd)) { ?>
    <option value="<?= $t['id_ttd']; ?>">
      <?= $t['penanda_tangan']; ?> - <?= $t['jabatan']; ?>
    </option>
  <?php } ?>
</select>

<hr>

<button class="btn btn-success w-100 mt-3">
Cetak Surat
</button>

</form>

</div>
</div>
</div>
</div>

</div>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>