<?php
include '../includes/auth.php';
include '../config/database.php';

// Ambil koordinat sekarang
$data = mysqli_fetch_assoc(mysqli_query($con,"SELECT latitude, longitude FROM desa LIMIT 1"));

$lat = $data['latitude'] ?? '-6.200000';
$lng = $data['longitude'] ?? '106.816666';
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Update Peta Desa</title>

<?php include 'includes/header.php'; ?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Optional: Leaflet MarkerCluster untuk banyak marker -->
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<style>
#map {
    height: 400px;
    width: 100%;
    border-radius: 10px;
}
</style>
</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container mt-4">

<h4>Update Lokasi Peta Desa</h4>

<form action="aksi/peta_update.php" method="post">

 <div id="map" style="height: 400px;"></div>

<div class="row">
    <div class="col-md-6">
        <label>Latitude</label>
        <input type="text" name="latitude" id="lat" 
               value="<?= $lat ?>" 
               class="form-control" required>
    </div>
    <div class="col-md-6">
        <label>Longitude</label>
        <input type="text" name="longitude" id="lng" 
               value="<?= $lng ?>" 
               class="form-control" required>
    </div>
</div>

<button type="submit" class="btn btn-success mt-3">
    Simpan Lokasi
</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>

</div>
</div>
<!-- =======================
     Leaflet JS Script
======================= -->
<script>
  // Inisialisasi peta
  var map = L.map('map').setView([-5.496010701111518, 105.54142454787743], 14);

  // Tile Layer Satelit (Esri)
  L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/' +
              'World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics',
      maxZoom: 19
  }).addTo(map);

  // Marker klik
  var marker;

  map.on('click', function(e) {
    var lat = e.latlng.lat.toFixed(6);
    var lng = e.latlng.lng.toFixed(6);

    if (marker) {
      marker.setLatLng(e.latlng);
    } else {
      marker = L.marker(e.latlng, {draggable:true}).addTo(map);
      marker.on('dragend', function(event){
        var position = event.target.getLatLng();
        document.getElementById('lat').value = position.lat.toFixed(6);
        document.getElementById('lng').value = position.lng.toFixed(6);
      });
    }

    document.getElementById('lat').value = lat;
    document.getElementById('lng').value = lng;
  });
  // Optional: Tambahkan control layer untuk ganti tampilan
  var baseMaps = {
      "Satelit": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
          attribution: 'Tiles &copy; Esri', maxZoom: 19
      }),
      "Map Normal": L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap', maxZoom: 19
      })
  };
  L.control.layers(baseMaps).addTo(map);
</script>


</body>
</html>
