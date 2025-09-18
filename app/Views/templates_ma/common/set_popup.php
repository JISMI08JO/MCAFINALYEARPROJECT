
<div class="modal fade" id="ma-popup" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content" id="ma-popupContent">
</div>
</div>
</div>
<script nonce="<?=NONCE?>">
$('#ma-popup').on("keyup keypress", function(e) {
  var code = e.keyCode || e.which; 
  if (code  == 13) {               
      
    e.preventDefault();
    return false;
  }
});
</script>