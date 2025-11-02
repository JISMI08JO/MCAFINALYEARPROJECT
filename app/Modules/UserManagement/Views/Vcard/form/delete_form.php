<div class="content" id="ma-popupContent">
<div class="modal-header">
    <h6 class="modal-title">Delete Vcard</h6> <!-- You can set a title here -->
    <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
</div>
<div class="modal-body">
<?= form_open('Vcard/DeleteFile', 'id="image_form"'); ?>
        <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">

        <div class="form-group">
            Are Your sure you want to delete Record?
        </div>

    <div class="modal-footer">
        <button class="submit-btn-inner" type="submit" onclick="postPopupForm('#image_form', '<?= base_url('Vcard/DeleteFile') ?>');">YES&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
        <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">No&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
    </div>
    <?= form_close(); ?>
</div>
</div>