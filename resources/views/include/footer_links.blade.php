<!--**********************************
    Scripts
***********************************-->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Required vendors -->
<script src="{{ asset('admin/vendor/global/global.min.js') }}"></script>
<!-- <script src="{{ asset('admin/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script> -->
<script src="{{ asset('admin/js/custom.min.js') }}"></script>

<!-- Chart Morris plugin files -->
<script src="{{ asset('admin/vendor/raphael/raphael.min.js') }}"></script>
<script src="{{ asset('admin/vendor/morris/morris.min.js') }}"></script>

<!-- Datatable -->
<script src="{{ asset('admin/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin/js/plugins-init/datatables.init.js') }}"></script>

<!-- Chart piety plugin files -->
<script src="{{ asset('admin/vendor/peity/jquery.peity.min.js') }}"></script>

<!-- Init file -->
<script src="{{ asset('admin/js/plugins-init/widgets-script-init.js') }}"></script>

<!-- Summernote -->
<script src="{{ asset('admin/vendor/summernote/js/summernote.min.js') }}"></script>
<!-- Summernote init -->
<script src="{{ asset('admin/js/plugins-init/summernote-init.js') }}"></script>

<!-- Demo scripts -->
<script src="{{ asset('admin/js/dashboard/dashboard-2.js') }}"></script>

<!-- Svganimation scripts -->
<script src="{{ asset('admin/vendor/svganimation/vivus.min.js') }}"></script>
<script src="{{ asset('admin/vendor/svganimation/svg.animation.js') }}"></script>
<script src="{{ asset('admin/js/styleSwitcher.js') }}"></script>
<!-- Before closing </body> (footer_links) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        if (!$.fn.dataTable.isDataTable('.table')) {
            $('.table').DataTable({
                "pageLength": 10,
                "responsive": true
            });
        }
    });
</script>
