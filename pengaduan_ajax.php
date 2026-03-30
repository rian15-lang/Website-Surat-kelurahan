<?php
include '../../config/database.php';
include '../../includes/auth.php';

// READ
if(isset($_GET['aksi']) && $_GET['aksi']=='load_tl'){
  $no=1;
  $q=mysqli_query($con,"SELECT * FROM pengaduan_warga ORDER BY created_at DESC");
  while($d=mysqli_fetch_assoc($q)){
    echo "<tr>
      <td>$no</td>
      <td>$d[kode_pengaduan]</td>
      <td>$d[judul]</td>
      <td><span class='badge bg-".
        ($d['status']=='Baru'?'secondary':($d['status']=='Diproses'?'warning':'success'))
      ."'>$d[status]</span></td>
      <td>".($d['tindak_lanjut'] ?: '-')."</td>
      <td>
        <button class='btn btn-sm btn-warning'
          onclick='tambahTL($d[id])'>Kelola</button>
        <button class='btn btn-sm btn-danger'
          onclick='hapusTL($d[id])'>Hapus</button>
      </td>
    </tr>";
    $no++;
  }
  exit;
}

// DETAIL
if(isset($_GET['aksi']) && $_GET['aksi']=='detail'){
  $id=intval($_GET['id']);
  echo json_encode(mysqli_fetch_assoc(
    mysqli_query($con,"SELECT id,kode_pengaduan,status,tindak_lanjut FROM pengaduan_warga WHERE id='$id'")
  ));
  exit;
}

// CREATE / UPDATE
if(isset($_POST['aksi']) && $_POST['aksi']=='simpan_tl'){
  $id=intval($_POST['id']);
  $status=mysqli_real_escape_string($con,$_POST['status']);
  $tl=mysqli_real_escape_string($con,$_POST['tindak_lanjut']);

  mysqli_query($con,"
    UPDATE pengaduan_warga SET
    status='$status',
    tindak_lanjut='$tl'
    WHERE id='$id'
  ");
  exit;
}

// DELETE
if(isset($_GET['aksi']) && $_GET['aksi']=='hapus_tl'){
  $id=intval($_GET['id']);
  mysqli_query($con,"UPDATE pengaduan_warga SET tindak_lanjut=NULL WHERE id='$id'");
  exit;
}
?>