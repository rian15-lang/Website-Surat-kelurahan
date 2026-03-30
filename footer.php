

<!-- FOOTER -->
<footer class="bg-white text-center py-3 border-top">
  <small>© <?= date('Y') ?> Sistem Informasi Kelurahan</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {

    const sidebar = document.getElementById('sidebar');
    const main    = document.querySelector('.main');

    window.toggleSidebar = () => {
    // MODE MOBILE
      if (window.innerWidth <= 768) {
        sidebar.classList.toggle('show');
        return;
      }

    // MODE DESKTOP
      sidebar.classList.toggle('collapsed');
      main.classList.toggle('collapsed');

    // tutup semua submenu
      document.querySelectorAll('.has-submenu')
      .forEach(el => el.classList.remove('open'));
    };

    document.querySelectorAll('.submenu-toggle').forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();

        const parent = btn.closest('.has-submenu');

        document.querySelectorAll('.has-submenu')
        .forEach(el => el !== parent && el.classList.remove('open'));

        parent.classList.toggle('open');
      });
    });

  // klik luar (mobile & collapsed)
    document.addEventListener('click', e => {
      if (
        sidebar.classList.contains('show') &&
        !e.target.closest('#sidebar') &&
        !e.target.closest('.btn')
        ) {
        sidebar.classList.remove('show');
    }
  });

  });


</script>

