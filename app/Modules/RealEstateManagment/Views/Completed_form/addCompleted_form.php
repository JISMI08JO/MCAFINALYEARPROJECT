<style>
    .field-error {
        color: red;
    }

    .custom-width {
        width: 70%;
        display: inline-flex;
    }

    .required:after {
        content: " *";
        color: red;
    }

    .role-item {
        padding: 5px 10px;
        border-radius: 5px;
        display: flex;
        align-items: center;
    }

    .role-item span {
        margin-right: 10px;
    }

    .role-item i {
        cursor: pointer;
    }

    .input-container {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .input-container label {
        margin-right: 10px;
    }

    .input-container input {
        flex: 1;
        margin-right: 10px;
    }

    .input-container i {
        cursor: pointer;
    }

    .selected-coordinators ul {
        list-style-type: none;
        padding-left: 0;
    }

    .selected-coordinators ul li {
        display: inline-block;
        background-color: #f1f1f1;
        margin-right: 5px;
        padding: 5px 10px;
        border-radius: 3px;
    }

    .remove-btn {
        background-color: #43939e;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        padding: 0 5px;
        margin-left: 5px;
    }

    .req-field {
        color: red;
    }
</style>
<div class="content" id="ma-popupContent">
    <?= form_open('', ['id' => 'project_form', 'method' => 'post']); ?>
    <div class="modal-header">
        <h6 class="modal-title">Add Complete Project</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">
    <input type="hidden" class="form-control" id="comp_id" name="comp_id"
        value="<?= set_value('comp_id', isset($comp_id) ? $comp_id : '') ?>">

    <div class="form-group">
        <label for="comp_title">Complete Project Title<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="comp_title" name="comp_title"
            value="<?= set_value('comp_title', $form_values['comp_title'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('comp_title') : '' ?></div>
    </div>
    <div class="form-group">
        <label for="comp_location">Complete Project Address<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="comp_location" name="comp_location"
            value="<?= set_value('comp_location', $form_values['comp_location'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('comp_location') : '' ?></div>
    </div>
    <div class="modal-footer">
        <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span
                class="glyphicon glyphicon-remove"></span></button>
        <button class="submit-btn-inner" type="submit"
            onclick="postPopupForm('#project_form', '<?= base_url('Completed_projects/addProject') ?>');">Submit&nbsp;<span
                class="glyphicon glyphicon-ok"></span></button>
    </div>
    <?= form_close(); ?>
</div>