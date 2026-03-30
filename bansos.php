<?php
include '../config/database.php';
include '../includes/auth.php';
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Usulan Bantuan Sosial</title>

<?php include 'includes/header.php'; ?>

</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-4">📋 Tindak Lanjut Usulan Bantuan Sosial</h4>

    <div id="alert"></div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Jenis</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no=1;
        $query = mysqli_query($con,"SELECT * FROM bansos_usulan ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($query)) :
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['kode_usulan'] ?></td>
                <td><?= $row['nik'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['jenis_bansos'] ?></td>
                <td>
                    <span class="badge 
                    <?= $row['status']=='Diajukan'?'bg-secondary':
                        ($row['status']=='Diverifikasi'?'bg-warning':
                        ($row['status']=='Disetujui'?'bg-success':'bg-danger')) ?>">
                        <?= $row['status'] ?>
                    </span>
                </td>
                <td>
                <button class="btn btn-sm btn-primary btnTindak"
                    data-id="<?= $row['id'] ?>"
                    data-status="<?= $row['status'] ?>"
                    data-ket="<?= htmlspecialchars($row['tindak_lanjut']) ?>">
                    Tindak Lanjut
                </button>

                <a href="aksi/bansos_hapus.php?id=<?= $row['id'] ?>"
                class="btn btn-sm btn-danger"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
                </a>
            </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="modalTindak">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formTindak">
        <div class="modal-header">
          <h5 class="modal-title">Tindak Lanjut Usulan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

            <input type="hidden" name="id" id="id">

            <div class="mb-3">
                <label>Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Diajukan">Diajukan</option>
                    <option value="Diverifikasi">Diverifikasi</option>
                    <option value="Disetujui">Disetujui</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Keterangan Tindak Lanjut</label>
                <textarea name="tindak_lanjut" id="tindak_lanjut" class="form-control"></textarea>
            </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).on('click','.btnTindak', function(){
    $('#id').val($(this).data('id'));
    $('#status').val($(this).data('status'));
    $('#tindak_lanjut').val($(this).data('ket'));

    new bootstrap.Modal(document.getElementById('modalTindak')).show();
});

$('#formTindak').submit(function(e){
    e.preventDefault();

    $.ajax({
        url:'aksi/bansos_update.php',
        type:'POST',
        data: $(this).serialize(),
        success:function(res){
            $('#modalTindak').modal('hide');
            $('#alert').html('<div class="alert alert-success">Berhasil disimpan</div>');
            setTimeout(()=>location.reload(),1000);
        }
    });
});
</script>

</body>
</html>
