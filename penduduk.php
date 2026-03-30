<?php
include '../config/database.php';
include '../includes/auth.php';

?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Penduduk</title>

<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container my-4">

<?php if(isset($_GET['import'])): ?>
<div class="alert alert-success">
  Import selesai.<br>
  Berhasil: <b><?= $_GET['berhasil'] ?></b><br>
  Duplikat (dilewati): <b><?= $_GET['duplikat'] ?></b>
</div>
<?php endif; ?>


<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">📋 Data Penduduk</h4>

  <div class="d-flex gap-2">
    <button class="btn btn-success btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah">
      <i class="bi bi-plus-circle"></i> Tambah
    </button>

    <a href="aksi/penduduk_export.php"
       class="btn btn-primary btn-sm">
      <i class="bi bi-file-earmark-excel"></i> Export
    </a>

    <button class="btn btn-warning btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalImport">
      <i class="bi bi-upload"></i> Import
    </button>
  </div>
</div>

<div class="modal fade" id="modalImport" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <form method="post"
            enctype="multipart/form-data"
            action="aksi/penduduk_import.php">

        <div class="modal-header bg-warning">
          <h5 class="modal-title">Import Data Penduduk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <label class="form-label">Pilih File Excel</label>
          <input type="file"
                 name="file"
                 class="form-control"
                 accept=".csv,.xls"
                 required>

          <div class="alert alert-light mt-3 small">
            <strong>Format kolom wajib:</strong><br>
            No, NKK, NIK, Nama, Jenis Kelamin, Tempat Lahir, Tanggal Lahir,<br>
            Agama, Pekerjaan, Pendidikan, Status Pernikahan, Alamat, Telp, Status
            <hr class="my-2">
            <span class="text-muted">
              💡 Gunakan file hasil <b>Export</b> untuk menghindari kesalahan.
            </span>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-warning">
            <i class="bi bi-upload"></i> Import
          </button>
        </div>

      </form>

    </div>
  </div>
</div>


<table id="tablePenduduk" class="table table-bordered table-hover align-middle datatable">

<thead class="table-success">
<tr>
  <th>No</th>
  <th>NIK</th>
  <th>Nama</th>
  <th>JK</th>
  <th>Tgl Lahir</th>
  <th>Alamat</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$no=1;
$q = mysqli_query($con,"SELECT * FROM penduduk ORDER BY id DESC");
while($r=mysqli_fetch_assoc($q)):
?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $r['nik'] ?></td>
  <td><?= $r['nama'] ?></td>
  <td><?= $r['jenis_kelamin'] ?></td>
  <td><?= $r['tanggal_lahir'] ?></td>
  <td><?= $r['alamat'] ?></td>
  <td>
    <button class="btn btn-warning btn-sm"
      data-bs-toggle="modal"
      data-bs-target="#modalEdit<?= $r['id'] ?>">
      <i class="bi bi-pencil"></i>
    </button>
    <a href="aksi/penduduk_hapus.php?id=<?= $r['id'] ?>"
       onclick="return confirm('Hapus data?')"
       class="btn btn-danger btn-sm">
      <i class="bi bi-trash"></i>
    </a>
  </td>
</tr>
<div class="modal fade" id="modalEdit<?= $r['id'] ?>">
<div class="modal-dialog modal-xl">
<div class="modal-content">

<form method="post" action="aksi/penduduk_update.php" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<input type="hidden" name="foto_lama" value="<?= $r['foto'] ?>">

<div class="modal-header bg-warning">
<h5>Edit Data Penduduk</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row g-3">

<div class="col-md-4">
<label>NKK</label>
<input type="text" name="nkk" class="form-control" value="<?= $r['nkk'] ?>" required>
</div>

<div class="col-md-4">
<label>NIK</label>
<input type="text" name="nik" class="form-control" value="<?= $r['nik'] ?>" required>
</div>

<div class="col-md-4">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $r['nama'] ?>" required>
</div>

<div class="col-md-3">
<label>Jenis Kelamin</label>
<select name="jenis_kelamin" class="form-select">
<option <?= $r['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
<option <?= $r['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
</select>
</div>

<div class="col-md-3">
<label>Tempat Lahir</label>
<input type="text" name="tempat_lahir" class="form-control" value="<?= $r['tempat_lahir'] ?>">
</div>

<div class="col-md-3">
<label>Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" class="form-control" value="<?= $r['tanggal_lahir'] ?>">
</div>

<div class="col-md-3">
<label>Agama</label>
<input type="text" name="agama" class="form-control" value="<?= $r['agama'] ?>">
</div>

<div class="col-md-4">
<label>Pekerjaan</label>
<input type="text" name="pekerjaan" class="form-control" value="<?= $r['pekerjaan'] ?>">
</div>

<div class="col-md-4">
<label>Pendidikan</label>
<input type="text" name="pendidikan" class="form-control" value="<?= $r['pendidikan'] ?>">
</div>

<div class="col-md-4">
<label>Status Pernikahan</label>
<input type="text" name="status_pernikahan" class="form-control" value="<?= $r['status_pernikahan'] ?>">
</div>

<div class="col-md-6">
<label>Alamat</label>
<textarea name="alamat" class="form-control"><?= $r['alamat'] ?></textarea>
</div>

<div class="col-md-3">
<label>No Telp</label>
<input type="text" name="telp" class="form-control" value="<?= $r['telp'] ?>">
</div>

<div class="col-md-3">
<label>Status</label>
<select name="status" class="form-select">
<option <?= $r['status']=='Aktif'?'selected':'' ?>>Aktif</option>
<option <?= $r['status']=='Pindah'?'selected':'' ?>>Pindah</option>
<option <?= $r['status']=='Meninggal'?'selected':'' ?>>Meninggal</option>
</select>
</div>

<div class="col-md-4">
<label>Ganti Foto</label>
<input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png">
<small class="text-muted">Kosongkan jika tidak diganti</small>
</div>

<div class="col-md-2">
<img src="../assets/img/penduduk/<?= $r['foto'] ?>" class="img-thumbnail">
</div>

</div>

<div class="modal-footer">
<button class="btn btn-warning">Update</button>
</div>

</form>

</div>
</div>
</div>

<?php endwhile; ?>
</tbody>
</table>

<div class="modal fade" id="modalTambah">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<form method="post" action="aksi/penduduk_simpan.php" enctype="multipart/form-data">

<div class="modal-header bg-success text-white">
<h5>Tambah Data Penduduk</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row g-3">

<div class="col-md-4">
<label>NKK</label>
<input type="text" name="nkk" class="form-control" required>
</div>

<div class="col-md-4">
<label>NIK</label>
<input type="text" name="nik" class="form-control" required>
</div>

<div class="col-md-4">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="col-md-3">
<label>Jenis Kelamin</label>
<select name="jenis_kelamin" class="form-select" required>
<option value="">- Pilih -</option>
<option>Laki-laki</option>
<option>Perempuan</option>
</select>
</div>

<div class="col-md-3">
<label>Tempat Lahir</label>
<input type="text" name="tempat_lahir" class="form-control">
</div>

<div class="col-md-3">
<label>Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" class="form-control">
</div>

<div class="col-md-3">
<label>Agama</label>
<select name="agama" class="form-select">
<option>Islam</option>
<option>Kristen</option>
<option>Katolik</option>
<option>Hindu</option>
<option>Buddha</option>
<option>Konghucu</option>
</select>
</div>

<div class="col-md-4">
<label>Pekerjaan</label>
<input type="text" name="pekerjaan" class="form-control">
</div>

<div class="col-md-4">
<label>Pendidikan</label>
<input type="text" name="pendidikan" class="form-control">
</div>

<div class="col-md-4">
<label>Status Pernikahan</label>
<select name="status_pernikahan" class="form-select">
<option>Belum Kawin</option>
<option>Kawin</option>
<option>Cerai Hidup</option>
<option>Cerai Mati</option>
</select>
</div>

<div class="col-md-6">
<label>Alamat</label>
<textarea name="alamat" class="form-control"></textarea>
</div>

<div class="col-md-3">
<label>No. Telp</label>
<input type="text" name="telp" class="form-control">
</div>

<div class="col-md-3">
<label>Status Penduduk</label>
<select name="status" class="form-select">
<option>Aktif</option>
<option>Pindah</option>
<option>Meninggal</option>
</select>
</div>

<div class="col-md-4">
<label>Foto (JPG/PNG, max 2MB)</label>
<input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
</div>

</div>

<div class="modal-footer">
<button class="btn btn-success">Simpan</button>
</div>

</form>
</div>
</div>
</div>

</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function(){
  $('#tablePenduduk').DataTable({
    pageLength: 5,
    lengthMenu: [5,10,25,50],
    responsive: true,
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_ data",
      info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
      paginate: {
        next: "›",
        previous: "‹"
      }
    }
  });
});
</script>

</body>
</html>