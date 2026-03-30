<?php
include '../config/database.php';
include '../includes/auth.php';
include '../includes/functions.php';

$q = mysqli_query($con,"SELECT * FROM berita b JOIN kategori k ON k.id=b.kategori_id ORDER BY b.id DESC");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Berita</title>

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
              <h4>Manajemen Berita</h4>
              <a href="berita_tambah.php" class="btn btn-primary mb-3">+ Tambah Berita</a>

              <table class="table table-bordered">
                <tr>
                  <th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th>
                </tr>
                <?php $no=1; while($r=mysqli_fetch_assoc($q)){ ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($r['judul']) ?></td>
                    <td><?= esc($r['nama_kategori']) ?></td>
                    <td><span class="badge bg-<?= $r['status']=='publish'?'success':'secondary' ?>">
                      <?= $r['status'] ?></span>
                    </td>
                    <td>
                      <a href="berita_edit.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                      <a href="berita_hapus.php?id=<?= $r['id'] ?>"
                       onclick="return confirm('Hapus berita?')"
                       class="btn btn-danger btn-sm">Hapus</a>
                     </td>
                   </tr>
                 <?php } ?>
               </table>
             </div>
           </div>
         </div>
       </div>
     </div>
   </div>

   <?php include 'includes/footer.php'; ?>

   
<?php if (!empty($_SESSION['success'])): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil!',
  text: 'Berita berhasil disimpan',
  timer: 2000,
  showConfirmButton: false
});
</script>
<?php unset($_SESSION['success']); endif; ?>

 </body>
 </html>