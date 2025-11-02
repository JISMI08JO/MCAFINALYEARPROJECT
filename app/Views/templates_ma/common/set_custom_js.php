
<script type="text/javascript" src="<?=base_url().'assets/js/app.js'?>"></script>
<script src="https://www.google.com/recaptcha/api.js?render=<?=SITEKEY?>"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>


<?php 
if (!empty($custom_js_name)) {
    foreach ($custom_js_name as $custom_js_file) {
        ?>
<script type="text/javascript" src="<?=base_url().'assets/js/'.$custom_js_file?>"></script>
<?php } 
} ?>

