<!-- Footer -->
<footer class="sticky-footer bg-white">
  <div class="container my-auto">
    <div class="copyright text-center my-auto">
      <span>Copyright &copy; <?= date('Y'); ?> Aplikasi Manajemen User</span>
    </div>
  </div>
</footer>
<!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
  <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel"
  aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">Apakah Anda yakin ingin keluar dari sesi ini?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
        <a class="btn btn-danger" href="<?= BASEURL; ?>/auth/logout">Logout</a>
      </div>
    </div>
  </div>
</div>

<script src="<?= BASEURL; ?>/vendor/chart.js/Chart.min.js"></script>

<!-- JavaScript Core -->
<script src="<?= BASEURL; ?>/vendor/jquery/jquery.min.js"></script>
<script src="<?= BASEURL; ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASEURL; ?>/vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- SB Admin 2 -->
<script src="<?= BASEURL; ?>/js/sb-admin-2.min.js"></script>

<!-- Optional Plugins -->
<script src="<?= BASEURL; ?>/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="<?= BASEURL; ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="<?= BASEURL; ?>/js/demo/datatables-demo.js"></script>

<script src="<?= BASEURL; ?>/js/dist/sweetalert2.all.min.js"></script>

<!-- Custom App Script -->
<script src="<?= BASEURL; ?>/js/script.js"></script>

<script>
  function jam() {
    const e = document.getElementById('jam');
    if (!e) return;
    const d = new Date();
    const h = d.getHours().toString().padStart(2, '0');
    const m = d.getMinutes().toString().padStart(2, '0');
    const s = d.getSeconds().toString().padStart(2, '0');
    e.innerHTML = `${h}:${m}:${s}`;
    setTimeout(jam, 1000);
  }
  window.onload = jam;
</script>


</body>
</html>
