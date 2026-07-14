<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.bootstrap5.js"></script>

<!-- Font Awesome -->
<script src="https://use.fontawesome.com/releases/v5.15.4/js/all.js"></script>

<!-- CKEditor 4 Full -->
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<script>
    CKEDITOR.replace('alamat', {
        filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
        filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connector.php?comm$type=Files',
        height: '400px'
});
</script>


<script>
$(document).ready(function () {


    // DataTables
    if ($('#dataTable').length) {

        $('#dataTable').DataTable({
            pageLength: 10
        });

    }



    // CKEditor Alamat
    if (document.getElementById('alamat')) {

        CKEDITOR.replace('alamat', {

            height: 300

        });

    }


});
</script>


</body>
</html>