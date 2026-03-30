<?php
include '../../config/database.php';
include '../../includes/auth.php';

/*
|--------------------------------------------------------------------------
| MODE 1 : SIMPAN DATA (POST)
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['cetak'])) {

    $template_id = intval($_GET['id']);

    
    $ttd_id      = $_POST['ttd_id'];

    // simpan semua data form sebagai JSON
    $data_surat = json_encode($_POST, JSON_UNESCAPED_UNICODE);

    // INSERT sekali saja
    mysqli_query($con, "
        INSERT INTO surat (template_id, data_surat, id_ttd)
        VALUES ('$template_id', '$data_surat', '$ttd_id')
    ");

    // ambil ID surat yang baru dibuat
    $surat_id = mysqli_insert_id($con);
    $kode_surat   = "SK"; // contoh: SK = Surat Keterangan (bisa kamu sesuaikan)
    $nomor_agenda = sprintf("%03d", $surat_id);
    function bulanRomawi($bulan){
      $romawi = [
          1=>'I','II','III','IV','V','VI',
          'VII','VIII','IX','X','XI','XII'
      ];
      return $romawi[(int)$bulan];
  }
  
  $bulan = bulanRomawi(date('m'));
    $tahun        = date('Y');

    $nomor_surat = "$kode_surat/$nomor_agenda/KEL-LAMB/$bulan/$tahun";
    mysqli_query($con, "
    UPDATE surat
    SET nomor_surat = '$nomor_surat'
    WHERE id = '$surat_id'");

    // REDIRECT (PRG PATTERN) → ANTI DUPLICATE
    header("Location: surat.php?cetak=$surat_id");
    exit;
}

/*
|--------------------------------------------------------------------------
| MODE 2 : CETAK SURAT (GET)
|--------------------------------------------------------------------------
*/
if (!isset($_GET['cetak'])) {
    die('Akses tidak valid');
}

$surat_id = intval($_GET['cetak']);

/* Ambil surat + TTD */
$ds = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT s.*, t.penanda_tangan, t.file_ttd, t.jabatan
    FROM surat s
    JOIN ttd t ON t.id_ttd = s.id_ttd
    WHERE s.id = '$surat_id'
"));

/* Ambil template */
$template = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT * FROM template_surat WHERE id='{$ds['template_id']}'
"));

/* Ambil desa */
$id_desa = $_SESSION['admin']['id_desa'];
$desa = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT * FROM desa WHERE id_desa='$id_desa'
"));

/* Decode data surat */
$data = json_decode($ds['data_surat'], true);

/* Parsing isi template */
$isi = $template['isi_template'];
foreach ($data as $key => $val) {
    $isi = str_replace('{{'.$key.'}}', htmlspecialchars($val), $isi);
}

/* Placeholder tambahan */
$isi = str_replace('{{nama_desa}}', strtoupper($desa['nama_desa']), $isi);
?>
<!doctype html>
<html>
<head>
<title>Cetak Surat</title>
<style>
body{
  font-family:"Times New Roman";
  font-size:12pt;
}
@media print{
  button{display:none;}
}
.garis-tipis{
  border:0;
  border-top:1px solid #000;
  margin:2px 0 0 0;
}
.garis-tebal{
  border:0;
  border-top:3px solid #000;
  margin:1px 0 15px 0;
}
.ttd{
  width:200px;
}
</style>
</head>

<body onload="window.print()">

<button onclick="window.print()">Print</button>

<!-- KOP SURAT -->
<table width="100%" cellpadding="2">
<tr>
  <td width="80">
    <img src="../../assets/img/<?= $desa['logo']; ?>" style="width:70px;">
  </td>
  <td align="center">
    <b>PEMERINTAH <?= $desa['jenis_tingkat2']=='Kabupaten'?'KABUPATEN':'KOTA'; ?> <?= strtoupper($desa['kabupaten']); ?></b><br>
    <b>KECAMATAN <?= strtoupper($desa['kecamatan']); ?></b><br>
    <b style="font-size:16pt;">
      <?= strtoupper($desa['jenis_desa']=='Desa'?'DESA':'KELURAHAN'); ?>
      <?= strtoupper($desa['nama_desa']); ?>
    </b><br>
    <i style="font-size:10pt;">
      Sekretariat : <?= $desa['alamat_kantor']; ?>
    </i>
  </td>
  <td width="80"></td>
</tr>
</table>

<hr class="garis-tipis">
<hr class="garis-tebal">

<!-- JUDUL -->
<h3 align="center" style="text-decoration: underline;">
  <?= strtoupper($template['nama_surat']); ?>
</h3>
<p align="center" style="margin-top:-15px;">
  Nomor : <?= $ds['nomor_surat']; ?>
</p>

<!-- ISI SURAT -->
<?= $isi; ?>

<br><br>

<!-- TANDA TANGAN -->
<table width="100%">
<tr>
  <td width="50%"></td>
  <td align="center">
  <?php
function tanggalIndo($tanggal){
    $bulan = [
        1 => 'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    ];

    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}
?>

<?= $desa['nama_desa']; ?>, <?= tanggalIndo(date('Y-m-d')); ?><br>
    <?= ucfirst($ds['jabatan']); ?><br>
    <img src="<?= $ds['file_ttd']; ?>" class="ttd"><br>
    <u><b><?= $ds['penanda_tangan']; ?></b></u>
  </td>
</tr>
</table>

</body>
</html>
