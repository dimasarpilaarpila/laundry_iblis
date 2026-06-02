<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Bootstrap Datepicker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {

    // DataTables
    $('#tabel-pelanggan').DataTable();

    // Datepicker
    $('.tanggal').datepicker({
        format: "dd-mm-yyyy",
        autoclose: true,
        todayHighlight: true
    });

    // Select2
    $('.select-pelanggan').select2({
        placeholder: "Pilih atau cari pelanggan",
        allowClear: true,
        width: '100%'
    });

});
$('.tanggal').datepicker({
    format: "yyyy-mm-dd",
    autoclose: true,
    todayHighlight: true
});

</script>

</body>
</html>
