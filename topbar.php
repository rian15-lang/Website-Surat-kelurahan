<?php
// HITUNG DATA MENUNGGU

$qSurat     = mysqli_query($con,"SELECT COUNT(*) as jml FROM permohonan_surat WHERE status='Diajukan'");
$dSurat     = mysqli_fetch_assoc($qSurat);

$qPengaduan = mysqli_query($con,"SELECT COUNT(*) as jml FROM pengaduan_warga WHERE status='Diajukan'");
$dPengaduan = mysqli_fetch_assoc($qPengaduan);

$qBansos    = mysqli_query($con,"SELECT COUNT(*) as jml FROM bansos_usulan WHERE status='Diajukan'");
$dBansos    = mysqli_fetch_assoc($qBansos);

$qAspirasi  = mysqli_query($con,"SELECT COUNT(*) as jml FROM aspirasi_warga WHERE status='Disampaikan'");
$dAspirasi  = mysqli_fetch_assoc($qAspirasi);

$totalNotif = $dSurat['jml'] + $dPengaduan['jml'] + $dBansos['jml'] + $dAspirasi['jml'];
?>
 
      <!-- TOPBAR -->
      <nav class="navbar navbar-expand bg-white shadow-sm px-3 py-2 sticky-top">
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-success btn-sm d-flex align-items-center justify-content-center"
          onclick="toggleSidebar()">
          <i class="bi bi-list fs-5"></i>
        </button>

        <div class="ms-2">
          <div class="fw-semibold lh-1">Pelayanan Masyarakat</div>
          <small class="text-muted">Desa Digital</small>
        </div>
      </div>

      <!-- RIGHT -->
     <!-- RIGHT SECTION -->
<div class="ms-auto d-flex align-items-center gap-3">

  <!-- NOTIFIKASI -->
  <div class="dropdown">
    <a href="#" class="position-relative text-decoration-none"
       data-bs-toggle="dropdown">

      <i class="bi bi-bell fs-4 text-success"></i>

      <span id="notifBadge"
            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
      </span>
    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2"
        style="width:320px;border-radius:12px">

      <li class="fw-semibold px-2 mb-2 d-flex justify-content-between">
        <span>Notifikasi</span>
        <span id="notifTotalSmall" class="badge bg-success rounded-pill"></span>
      </li>

      <div id="notifList">
        <li class="text-center text-muted small py-2">Memuat...</li>
      </div>

    </ul>
  </div>
  |
  <!-- PROFILE -->
  <div class="dropdown">
    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
       data-bs-toggle="dropdown">
      <span class="fw-medium text-dark"><?= $_SESSION['admin']['nama']; ?></span>
      <i class="bi bi-person-circle fs-4 text-success"></i>
    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0"
        style="border-radius:12px">
      <li>
        <a class="dropdown-item" href="profile_admin.php">
          <i class="bi bi-person me-2"></i>Profil
        </a>
      </li>
      <li>
        <a class="dropdown-item" href="profile_web.php">
          <i class="bi bi-globe me-2"></i>Profile Website
        </a>
      </li>
      <li><hr class="dropdown-divider"></li>
      <li>
        <a class="dropdown-item text-danger" href="logout.php">
          <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>
      </li>
    </ul>
  </div>

</div>

  </nav>
<script>
async function loadNotif(){
  try{
    const res  = await fetch('ajax/notifikasi.php');
    const data = await res.json();

    const badge = document.getElementById('notifBadge');
    const list  = document.getElementById('notifList');
    const totalSmall = document.getElementById('notifTotalSmall');

    // BADGE
    if(data.total > 0){
      badge.classList.remove('d-none');
      badge.innerText = data.total;
      totalSmall.innerText = data.total;
    } else {
      badge.classList.add('d-none');
      totalSmall.innerText = 0;
    }

    // LIST
    let html = '';

    if(data.total == 0){
      html = `<li class="text-center text-muted small py-2">
                Tidak ada notifikasi
              </li>`;
    } else {

      if(data.surat > 0){
        html += `
        <li>
          <a class="dropdown-item d-flex justify-content-between align-items-center"
             href="permohonan_surat.php">
             <span><i class="bi bi-file-earmark-text text-success me-2"></i>Permohonan Surat</span>
             <span class="badge bg-danger">${data.surat}</span>
          </a>
        </li>`;
      }

      if(data.pengaduan > 0){
        html += `
        <li>
          <a class="dropdown-item d-flex justify-content-between align-items-center"
             href="pengaduan.php">
             <span><i class="bi bi-exclamation-circle text-warning me-2"></i>Pengaduan</span>
             <span class="badge bg-danger">${data.pengaduan}</span>
          </a>
        </li>`;
      }

      if(data.bansos > 0){
        html += `
        <li>
          <a class="dropdown-item d-flex justify-content-between align-items-center"
             href="bansos.php">
             <span><i class="bi bi-gift text-primary me-2"></i>Pengajuan Bansos</span>
             <span class="badge bg-danger">${data.bansos}</span>
          </a>
        </li>`;
      }

      if(data.aspirasi > 0){
        html += `
        <li>
          <a class="dropdown-item d-flex justify-content-between align-items-center"
             href="aspirasi.php">
             <span><i class="bi bi-chat-dots text-info me-2"></i>Aspirasi</span>
             <span class="badge bg-danger">${data.aspirasi}</span>
          </a>
        </li>`;
      }
    }

    list.innerHTML = html;

  } catch(err){
    console.log('Notif error:', err);
  }
}

// Load pertama kali
loadNotif();

// Auto refresh tiap 10 detik
setInterval(loadNotif, 10000);
</script>
