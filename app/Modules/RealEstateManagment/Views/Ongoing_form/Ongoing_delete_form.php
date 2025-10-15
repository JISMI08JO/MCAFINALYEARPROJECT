<style>
    .del-func {
        color: red;
        font-family: bold;
    }
</style>
<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">Delete Ongoing Project</h6> <!-- You can set a title here -->
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Ongoing/Delete', 'id="image_form"'); ?>
        <input type="hidden" class="form-control" id="pro_id" name="pro_id"
            value="<?= set_value('pro_id', isset($pro_id) ? $pro_id : '') ?>">
        <input type="hidden" class="form-control" id="id" name="id"
            value="<?= set_value('id', isset($id) ? $id : '') ?>">
        <div class="form-group">
            <span class="del-func"> Are Your sure you want to delete Ongoing Project?</span>
        </div>

        <div class="modal-footer">
            <button class="submit-btn-inner" type="submit"
                onclick="postPopupForm('#image_form', '<?= base_url('Ongoing/Delete') ?>');">YES&nbsp;<span
                    class="glyphicon glyphicon-ok"></span></button>
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">No&nbsp;<span
                    class="glyphicon glyphicon-remove"></span></button>
        </div>
        <?= form_close(); ?>
    </div>
</div>