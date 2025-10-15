<style>
    .del-func {
        color: red;
        font-family: bold;
    }
</style>
<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">Delete Completed Project</h6> <!-- You can set a title here -->
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Ongoing/Delete', 'id="image_form"'); ?>
        <input type="hidden" class="form-control" id="comp_id" name="comp_id"
            value="<?= set_value('comp_id', isset($comp_id) ? $comp_id : '') ?>">
        <input type="hidden" class="form-control" id="id" name="id"
            value="<?= set_value('id', isset($id) ? $id : '') ?>">
        <div class="form-group">
            <span class="del-func"> Are Your sure you want to delete Completed Project?</span>
        </div>

        <div class="modal-footer">
            <button class="submit-btn-inner" type="submit"
                onclick="postPopupForm('#image_form', '<?= base_url('Completed/Delete') ?>');">YES&nbsp;<span
                    class="glyphicon glyphicon-ok"></span></button>
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">No&nbsp;<span
                    class="glyphicon glyphicon-remove"></span></button>
        </div>
        <?= form_close(); ?>
    </div>
</div>