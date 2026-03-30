<?php
include '../config/database.php';
include '../includes/auth.php';
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaduan Masyarakat</title>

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

<div class="container-fluid p-4">
  <h4 class="mb-4">Data Pengaduan Masyarakat</h4>
  <div class="row g-3">
      <div class="container mt-4">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead class="table-default">
                  <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tindak Lanjut</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="tlData"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
      <div class="modal fade" id="modalTL">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header">
              <h5 class="modal-title">Tindak Lanjut Pengaduan</h5>
              <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
              <input type="hidden" id="id">

              <div class="mb-2">
                <label>Kode Pengaduan</label>
                <input type="text" id="kode_pengaduan" class="form-control" readonly>
              </div>

              <div class="mb-2">
                <label>Status</label>
                <select id="status" class="form-select">
                  <option value="Baru">Baru</option>
                  <option value="Diproses">Diproses</option>
                  <option value="Selesai">Selesai</option>
                </select>
              </div>

              <div class="mb-2">
                <label>Tindak Lanjut</label>
                <textarea id="tindak_lanjut" class="form-control" rows="4"></textarea>
              </div>

              <div class="alert alert-danger d-none" id="errorTL">
                Tindak lanjut wajib diisi.
              </div>
            </div>

            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button class="btn btn-success" onclick="simpanTL()">Simpan</button>
            </div>

          </div>
        </div>
      </div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

      <?php include 'includes/footer.php'; ?>

      <script>
        let modalTL = new bootstrap.Modal(document.getElementById('modalTL'));

        loadTL();

        function loadTL(){
          $.get('ajax/pengaduan_ajax.php?aksi=load_tl', function(res){
            $('#tlData').html(res);
          });
        }

        function tambahTL(id){
          $('#errorTL').addClass('d-none');

          $.getJSON('ajax/pengaduan_ajax.php?aksi=detail&id='+id, function(d){
            $('#id').val(d.id);
            $('#kode_pengaduan').val(d.kode_pengaduan);
            $('#status').val(d.status);
            $('#tindak_lanjut').val(d.tindak_lanjut ?? '');
            modalTL.show();
          });
        }

        function simpanTL(){
          let tl = $('#tindak_lanjut').val().trim();
          if(tl===''){
            $('#errorTL').removeClass('d-none');
            return;
          }

          $.post('ajax/pengaduan_ajax.php',{
            aksi:'simpan_tl',
            id:$('#id').val(),
            status:$('#status').val(),
            tindak_lanjut:tl
          },function(){
            modalTL.hide();
            loadTL();
          });
        }

        function hapusTL(id){
          if(confirm('Hapus tindak lanjut?')){
            $.get('ajax/pengaduan_ajax.php?aksi=hapus_tl&id='+id,function(){
              loadTL();
            });
          }
        }
      </script>


    </body>
    </html>
