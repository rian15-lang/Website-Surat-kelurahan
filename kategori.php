<?php
include '../config/database.php';
include '../includes/auth.php';
include '../includes/functions.php';

if(isset($_POST['simpan'])){
  $n=$_POST['nama'];
  $s=slug($n);
  mysqli_query($con,"INSERT INTO kategori (nama,slug) VALUES('$n','$s')");
}

if(isset($_GET['hapus'])){
  mysqli_query($con,"DELETE FROM kategori WHERE id=".intval($_GET['hapus']));
}

$data=mysqli_query($con,"SELECT * FROM kategori");
?>

<h4>Kategori Berita</h4>

<form method="post" class="d-flex mb-3">
  <input name="nama" class="form-control me-2" placeholder="Nama kategori" required>
  <button name="simpan" class="btn btn-primary">Tambah</button>
</form>

<table class="table table-bordered">
<tr><th>No</th><th>Nama</th><th>Aksi</th></tr>
<?php $no=1; while($r=mysqli_fetch_assoc($data)){ ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= esc($r['nama']) ?></td>
  <td>
    <a href="?hapus=<?= $r['id'] ?>"
       onclick="return confirm('Hapus kategori?')"
       class="btn btn-danger btn-sm">Hapus</a>
  </td>
</tr>
<?php } ?>
</table>
