  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <strong>&copy; <?= date('Y') ?> Bidang Umum RSIG.</strong> All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 2.0 (CI3)
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- Scripts -->
<script src="<?=base_url('assets/adminLTE/plugins/jquery/jquery.min.js')?>"></script>
<script src="<?=base_url('assets/adminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
<script src="<?=base_url('assets/adminLTE/dist/js/adminlte.min.js')?>"></script>
<script src="<?=base_url('assets/adminLTE/plugins/datatables/jquery.dataTables.min.js')?>"></script>
<script src="<?=base_url('assets/adminLTE/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')?>"></script>
<script src="<?=base_url('assets/adminLTE/plugins/datatables-responsive/js/dataTables.responsive.min.js')?>"></script>

<script>
  $(function(){
    // Initialize DataTables if table exists
    if ($('.datatable').length){
      $('.datatable').DataTable({
        responsive: true,
        autoWidth: false,
      });
    }
  });
</script>
</body>
</html>
