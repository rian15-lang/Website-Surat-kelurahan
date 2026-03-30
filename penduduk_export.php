<?php
include '../../config/database.php';

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=data_penduduk.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
  /* Paksa Excel membaca sebagai TEXT */
  .str{
    mso-number-format:"\@";
  }
  table{
    border-collapse: collapse;
  }
  th, td{
    border:1px solid #000;
    padding:5px;
    font-size:12px;
  }
  th{
    background:#e9f5ee;
    font-weight:bold;
    text-align:center;
  }
</style>
</head>
<body>

<table>
  <tr>
    <th>No</th>
    <th>NKK</th>
    <th>NIK</th>
    <th>Nama</th>
    <th>Jenis Kelamin</th>
    <th>Tempat Lahir</th>
    <th>Tanggal Lahir</th>
    <th>Agama</th>
    <th>Pekerjaan</th>
    <th>Pendidikan</th>
    <th>Status Pernikahan</th>
    <th>Alamat</th>
    <th>Telp</th>
    <th>Status</th>
  </tr>

<?php
$no = 1;
$q = mysqli_query($con,"SELECT * FROM penduduk ORDER BY nama ASC");
while($r = mysqli_fetch_assoc($q)):
?>
  <tr>
    <td><?= $no++ ?></td>
    <td class="str"><?= $r['nkk'] ?></td>
    <td class="str"><?= $r['nik'] ?></td>
    <td><?= $r['nama'] ?></td>
    <td><?= $r['jenis_kelamin'] ?></td>
    <td><?= $r['tempat_lahir'] ?></td>
    <td class="str"><?= $r['tanggal_lahir'] ?></td>
    <td><?= $r['agama'] ?></td>
    <td><?= $r['pekerjaan'] ?></td>
    <td><?= $r['pendidikan'] ?></td>
    <td><?= $r['status_pernikahan'] ?></td>
    <td><?= str_replace(["\r","\n"], ' ', $r['alamat']) ?></td>
    <td class="str"><?= $r['telp'] ?></td>
    <td><?= $r['status'] ?></td>
  </tr>
<?php endwhile; ?>

</table>

</body>
</html>
