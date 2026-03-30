<?php
include '../../config/database.php';
include '../../includes/auth.php';

$id_desa = $_SESSION['admin']['id_desa'] ?? 1;

$ukuran = $_GET['ukuran'] ?? 'a4';

$tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$temp_id   = $_GET['temp_id'] ?? 1;

$query = mysqli_query($con,"
SELECT
s.id,
s.nomor_surat,
t.nama_surat,
s.data_surat,
s.dibuat_pada
FROM surat s
JOIN template_surat t ON s.template_id = t.id
WHERE DATE(s.dibuat_pada) BETWEEN '$tgl_awal' AND '$tgl_akhir'
AND s.template_id = '$temp_id'
ORDER BY s.dibuat_pada DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Preview Cetak</title>

<style>

/* =========================
   GLOBAL
========================= */
body {
    font-family: "Times New Roman", serif;
    font-size: 12pt;
    margin: 0;
    background: #e4e7ec;
}

/* =========================
   CONTROL BAR
========================= */
.control-bar {
    text-align: center;
    padding: 15px;
    background: #1e293b;
    color: white;
    position: sticky;
    top: 0;
    z-index: 999;
}

.control-bar select,
.control-bar button {
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    margin: 0 5px;
    font-size: 13px;
    cursor: pointer;
}

.btn-print { background: #16a34a; color: white; }
.btn-close { background: #dc2626; color: white; }

/* =========================
   PAGE PREVIEW (LANDSCAPE)
========================= */

.page {
    width: 297mm; /* diubah dari 210mm */
    margin: 15px auto;
    background: white;
    box-shadow: 0 0 15px rgba(0,0,0,0.15);
    box-sizing: border-box;
    padding: 10mm 10mm 10mm 15mm;
}

/* Gunakan before, bukan after */
.page + .page {
    page-break-before: always;
}

/* Khusus halaman 2 (pakai class manual lebih stabil) */
.page.page-2 {
    padding-top: 5mm !important;
}

/* =========================
   TABLE
========================= */
.table-modern {
    width: 100%;
    border-collapse: collapse;
    font-size: 11pt;
}

.table-modern th,
.table-modern td {
    border: 1px solid #333;
    padding: 6px;
    vertical-align: top;
}

.table-modern th {
    background: #f1f5f9;
}

/* =========================
   KOP
========================= */
.kop {
    border-bottom: 3px solid black;
    margin-bottom: 20px;
    padding-bottom: 10px;
}

.kop img {
    height: 70px;
}

/* =========================
   PRINT MODE
========================= */

@media print {

    @page {
        size: A4 landscape;
        margin: 10mm 10mm 10mm 15mm;
    }

    body {
        background: white;
    }

    .control-bar {
        display: none;
    }

    .page {
        margin: 0;
        box-shadow: none;
        padding: 0;
    }

    .page + .page {
        page-break-before: always;
    }

    .page.page-2 {
        margin-top: 5mm;
    }
}

/* =========================
   MODE F4
========================= */

.f4 .page {
    width: 330mm; /* diubah dari 210mm */
}

@media print {
    .f4 {
        page: folio;
    }

    @page folio {
        size: 330mm 210mm; /* landscape */
        margin: 10mm 10mm 10mm 15mm;
    }
}
</style>

</head>

<body class="<?= $ukuran ?>">

<div class="control-bar">

<label>Ukuran Kertas:</label>

<select onchange="updateUkuran(this.value)">
<option value="a4" <?=($ukuran=='a4')?'selected':''?>>A4</option>
<option value="f4" <?=($ukuran=='f4')?'selected':''?>>F4 / Folio</option>
</select>

<button onclick="window.print()" class="btn-print">🖨️ Cetak</button>
<button onclick="window.close()" class="btn-close">Tutup</button>

</div>

<div class="page">

<h2 align="center">LAPORAN SURAT KELUAR</h2>

<p>
Periode : <?= $tgl_awal ?> s/d <?= $tgl_akhir ?>
</p>

<table class="table-modern">

<thead>

<tr>
<th width="40">No</th>
<th>Nomor Surat</th>
<th>Template</th>
<th>Data Surat</th>
<th width="120">Tanggal</th>
</tr>

</thead>

<tbody>

<?php
$no=1;
while($row=mysqli_fetch_assoc($query)){

$data = json_decode($row['data_surat'], true);


?>

<tr>

<td align="center"><?= $no++ ?></td>

<td><?= htmlspecialchars($row['nomor_surat']) ?></td>

<td><?= htmlspecialchars($row['nama_surat']) ?></td>

<td>
Nama : <?= htmlspecialchars($data['nama'] ?? '-') ?><br>
NIK : <?= htmlspecialchars($data['nik'] ?? '-') ?><br>
Jenis Kelamin : <?= htmlspecialchars($data['jenis_kelamin'] ?? '-') ?><br>
Agama : <?= htmlspecialchars($data['agama'] ?? '-') ?><br>
Pekerjaan : <?= htmlspecialchars($data['pekerjaan'] ?? '-') ?><br>
Alamat : <?= htmlspecialchars($data['alamat'] ?? '-') ?>
</td>

<td align="center"><?= date('d-m-Y',strtotime($row['dibuat_pada'])) ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<script>

function updateUkuran(value){

const url=new URL(window.location.href);
url.searchParams.set('ukuran',value);
window.location.href=url.toString();

}

</script>

</body>
</html>