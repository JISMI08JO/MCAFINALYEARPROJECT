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
    p {
    color: #43939e;
}
</style>
<div class="content" id="ma-popupContent">
<div class="modal-header">
        <h6 class="modal-title">Add Ongoing Project</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <?= form_open('', ['id' => 'project_form', 'method' => 'post']); ?>
    <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">
    <input type="hidden" class="form-control" id="pro_id" name="pro_id"
        value="<?= set_value('pro_id', isset($pro_id) ? $pro_id : '') ?>">

    <div class="form-group">
        <label for="pro_title">Project Title<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="pro_title" name="pro_title"
            value="<?= set_value('pro_title', $form_values['pro_title'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('pro_title') : '' ?></div>
    </div>
    <div class="form-group">
        <label for="pro_address">Project Address<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="pro_address" name="pro_address"
            value="<?= set_value('pro_address', $form_values['pro_address'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('pro_address') : '' ?></div>
    </div>
    <div class="form-group">
        <label for="pro_rerano">RERA Number<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="pro_rerano" name="pro_rerano"
            value="<?= set_value('pro_rerano', $form_values['pro_rerano'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('pro_rerano') : '' ?></div>
    </div>
    <div class="form-group">
        <label for="pro_location">Project Location<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="pro_location" name="pro_location"
            value="<?= set_value('pro_location', $form_values['pro_location'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('pro_location') : '' ?></div>
    </div>
    <div class="form-group">
        <label for="pro_details_link">Project Details Link<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="pro_details_link" name="pro_details_link"
            value="<?= set_value('pro_details_link', $form_values['pro_details_link'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('pro_details_link') : '' ?></div>
    </div>

    <div class="form-group">
        <label for="type">Type</label>
        <input type="text" class="form-control" id="type" name="type"
            value="<?= set_value('type', $form_values['type'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('type') : '' ?></div>
    </div>

    <div class="form-group">
        <label for="amount">Amount</label>
        <input type="text" class="form-control" id="amount" name="amount"
            value="<?= set_value('amount', $form_values['amount'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('amount') : '' ?></div>
    </div>

    <div class="form-group">
        <label for="area">Area</label>
        <input type="text" class="form-control" id="area" name="area"
            value="<?= set_value('area', $form_values['area'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('area') : '' ?></div>
    </div>

    <div class="form-group">
        <label for="area">Amenities</label>
        <input type="text" class="form-control" id="amenities" name="amenities"
            value="<?= set_value('amenities', $form_values['amenities'] ?? '') ?>">
        <div class="field-error"><?= isset($validation) ? $validation->getError('amenities') : '' ?></div>
    </div>
    <div class="form-group">
        <label for="Youtube_link">YouTube Link<span class="req-field">*</span></label>
        <input type="text" class="form-control" id="Youtube_link" name="Youtube_link"
            value="<?= set_value('Youtube_link', $form_values['Youtube_link'] ?? '') ?>">
        <p>Enter the link starting with https</p>
        <div class="field-error"><?= isset($validation) ? $validation->getError('Youtube_link') : '' ?></div>
    </div>


    <div class="modal-footer">
        <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span
                class="glyphicon glyphicon-remove"></span></button>
        <button class="submit-btn-inner" type="submit"
            onclick="postPopupForm('#project_form', '<?= base_url('Ongoing_projects/Add') ?>');">Submit&nbsp;<span
                class="glyphicon glyphicon-ok"></span></button>
    </div>
    <?= form_close(); ?>
</div>