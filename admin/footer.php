
    <div class="clearfix"></div>
    <div class="container-fluid footer">
        <div class="row">
            <div class="col-12">
                <p class="text-center">&copy; Copyright <?= date('Y') ?>. Developed by Suraj</p>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="assets/js/popper.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.9.1/tinymce.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('.select2').select2();
        });
    </script>
</body>
</html>
<?php
    $_SESSION['type'] = '';
    $_SESSION['message'] = '';
?>