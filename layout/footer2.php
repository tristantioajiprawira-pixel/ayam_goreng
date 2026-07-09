    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>



    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>


<!-- Font Awesome CDN - Load All Styles -->
<!-- Font Awesome JS CDN - Load All Styles -->
<!-- Font Awesome Online Versi Terbaru v6.6.0 - Taruh di footer.php -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js" data-auto-replace-svg="nest" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<script>
   
        CKEDITOR.replace('alamat',
        {
            filebrowserBrowseUrl: "aset/ckfinder/ckfinder.html",
            filebrowserUploadUrl: "aset/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files"
        });
        
    
</script>
<script>
    $(document).ready(function () {
        $('#example').DataTable();
    });
</script>

</body>

</html>