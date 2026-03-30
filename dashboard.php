<?php
include '../includes/auth.php';
include '../config/database.php';



/* =========================
   STATISTIK WEBSITE
========================= */

$jml_berita   = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM berita"))[0];
$jml_publish  = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM berita WHERE status='publish'"))[0];
$jml_kategori = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM kategori"))[0];
$total_views  = mysqli_fetch_row(mysqli_query($con,"SELECT SUM(views) FROM berita"))[0] ?? 0;

/* =========================
   STATISTIK DESA
========================= */

$jml_penduduk   = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM penduduk"))[0] ?? 0;
$jml_surat      = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM permohonan_surat"))[0] ?? 0;
$jml_pengaduan  = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM pengaduan_warga"))[0] ?? 0;
$jml_aspirasi   = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM aspirasi_warga"))[0] ?? 0;
$jml_bansos     = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM bansos_usulan"))[0] ?? 0;

/* =========================
   PENGUNJUNG (contoh tabel: pengunjung)
========================= */
$jml_pengunjung = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM pengunjung"))[0] ?? 0;

$bulan = [];
$dataPengunjung = [];

$query = mysqli_query($con,"
    SELECT 
        MONTH(created_at) as bulan,
        COUNT(DISTINCT ip_address) as total
    FROM pengunjung
    WHERE YEAR(created_at) = YEAR(CURRENT_DATE())
    GROUP BY MONTH(created_at)
");

while($row = mysqli_fetch_assoc($query)){
    $bulan[] = date("M", mktime(0,0,0,$row['bulan'],1));
    $dataPengunjung[] = $row['total'];
}
?>
<?php
$online = mysqli_fetch_row(mysqli_query($con,"
    SELECT COUNT(DISTINCT ip_address) 
    FROM pengunjung
    WHERE created_at >= NOW() - INTERVAL 5 MINUTE
"))[0] ?? 0;
?>
<?php
$deviceData = mysqli_query($con,"
    SELECT device, COUNT(*) as total
    FROM pengunjung
    GROUP BY device
");

$deviceLabel = [];
$deviceTotal = [];

while($row = mysqli_fetch_assoc($deviceData)){
    $deviceLabel[] = $row['device'];
    $deviceTotal[] = $row['total'];
}
?>


<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin</title>

  <?php include 'includes/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style type="text/css">
.stat-modern {
  border-radius:16px;
  transition:.3s;
}
.stat-modern:hover {
  transform:translateY(-5px);
}
.icon-box {
  width:45px;
  height:45px;
  border-radius:12px;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-size:20px;
}
</style>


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

<h4 class="mb-4 fw-semibold">Dashboard Statistik Desa</h4>

<!-- CARD GRID -->
<div class="row g-4">

  <?php
  function statCard($title,$value,$icon,$color){
      echo "
      <div class='col-xl-3 col-md-4 col-6'>
        <div class='card border-0 shadow-sm h-100 stat-modern'>
          <div class='card-body d-flex justify-content-between align-items-center'>
            <div>
              <small class='text-muted'>$title</small>
              <h4 class='fw-bold mb-0'>$value</h4>
            </div>
            <div class='icon-box bg-$color'>
              <i class='bi $icon'></i>
            </div>
          </div>
        </div>
      </div>";
  }

  statCard("Total Penduduk",$jml_penduduk,"bi-people-fill","primary");
  statCard("Pengunjung Web",$jml_pengunjung,"bi-globe","success");
  statCard("Permohonan Surat",$jml_surat,"bi-file-earmark-text","warning");
  statCard("Pengaduan",$jml_pengaduan,"bi-exclamation-circle","danger");
  statCard("Aspirasi",$jml_aspirasi,"bi-chat-dots","info");
  statCard("Usulan Bansos",$jml_bansos,"bi-gift","secondary");
  statCard("Total Berita",$jml_berita,"bi-newspaper","dark");
  statCard("Total Views",$total_views,"bi-eye","success");
  statCard("Visitor Online",$online,"bi-activity","danger");

  ?>

</div>

<!-- GRAFIK -->
<div class="row mt-5 g-4">


  <div class="col-lg-8">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Statistik Layanan Desa</h6>
        <canvas id="layananChart" height="100"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Komposisi Data</h6>
        <canvas id="pieChart"></canvas>
      </div>
    </div>
  </div>

</div>
<div class="row mt-5 g-4">
 <div class="col-lg-8">
<div class="card shadow-sm border-0 mt-4">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Statistik Pengunjung</h6>
    <canvas id="chartPengunjung" height="100"></canvas>
  </div>
</div>
</div>
<div class="col-lg-4">
<div class="card shadow-sm border-0 mt-4">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Statistik Device</h6>
    <canvas id="deviceChart"></canvas>
  </div>
</div>
</div>

</div>
</div>

</div>
</div>
<?php include 'includes/footer.php'; ?>
<script>
const ctx = document.getElementById('layananChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Surat','Pengaduan','Aspirasi','Bansos'],
    datasets: [{
      label: 'Jumlah',
      data: [
        <?= $jml_surat ?>,
        <?= $jml_pengaduan ?>,
        <?= $jml_aspirasi ?>,
        <?= $jml_bansos ?>
      ],
      borderRadius:8
    }]
  },
  options: {
    responsive:true,
    plugins:{ legend:{display:false}},
    scales:{ y:{ beginAtZero:true }}
  }
});

const pie = document.getElementById('pieChart');
new Chart(pie, {
  type: 'doughnut',
  data: {
    labels: ['Penduduk','Pengunjung','Berita'],
    datasets: [{
      data: [
        <?= $jml_penduduk ?>,
        <?= $jml_pengunjung ?>,
        <?= $jml_berita ?>
      ]
    }]
  },
  options:{
    responsive:true,
    cutout:'65%'
  }
});
</script>

<script>
const ctxPengunjung = document.getElementById('chartPengunjung');

new Chart(ctxPengunjung, {
    type: 'line',
    data: {
        labels: <?= json_encode($bulan) ?>,
        datasets: [{
            label: 'Pengunjung Unik',
            data: <?= json_encode($dataPengunjung) ?>,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive:true,
        plugins:{
            legend:{display:true}
        },
        scales:{
            y:{beginAtZero:true}
        }
    }
});
</script>

<script>
async function loadOnline(){
  const res = await fetch('ajax/visitor_online.php');
  const total = await res.text();
  document.getElementById('onlineVisitor').innerText = total;
}

setInterval(loadOnline,10000);
</script>

<script>
new Chart(document.getElementById('deviceChart'),{
    type:'doughnut',
    data:{
        labels: <?= json_encode($deviceLabel) ?>,
        datasets:[{
            data: <?= json_encode($deviceTotal) ?>
        }]
    },
    options:{
        cutout:'65%',
        responsive:true
    }
});
</script>

</body>
</html>
