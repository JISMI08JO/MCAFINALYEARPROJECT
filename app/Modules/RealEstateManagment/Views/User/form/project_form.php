<div class="modal-header">
    <h6 class="modal-title">Add project</h6>
</div>
<div class="modal-body">
    <!-- <= form_open_multipart('project/confirm_project_form', ['id' => 'project_form']); ?> -->
    <!-- <= form_hidden('id', $id); ?> -->
    <div class="form-group">
        <label for="project_name">*PROJECT NAME</label>
        <input type="text" class="form-control" id="project_name" name="project_name" value="">
        <div class="field-error"><?= \Config\Services::validation()->getError('project_name'); ?></div>
    </div>
    <div class="form-group mt-3">
        <label for="client_name">*CLIENT NAME</label>
        <input type="text" class="form-control" id="client_name" name="client_name" value="">
        <div class="field-error"><?= \Config\Services::validation()->getError('client_name'); ?></div>
    </div>
    <div class="form-group mt-3">
        <label for="start_date">*START DATE</label>
        <input type="date" class="form-control" id="start_date" name="start_date" value="">
        <div class="field-error"><?= \Config\Services::validation()->getError('start_date'); ?></div>
    </div>
    <div class="form-group mt-3">
        <label for="end_date">*END DATE</label>
        <input type="date" class="form-control" id="end_date" name="end_date" value=">
        <div class="field-error"><?= \Config\Services::validation()->getError('end_date'); ?></div>
    </div>
    <div class="form-group mt-3">
        <label for="amount">*AMOUNT</label>
        <input type="text" class="form-control" id="amount" name="amount" value="">
        <div class="field-error"><?= \Config\Services::validation()->getError('amount'); ?></div>
    </div>
    <div class="form-group mt-3">
        <label for="email">*EMAIL</label>
        <input type="text" class="form-control" id="email" name="email" value="">
    </div>
    <div class="form-group mt-3">
        <label for="remark">*REMARK</label>
        <input type="text" class="form-control" id="remark" name="remark" value="">
        <div class="field-error"><?= \Config\Services::validation()->getError('remark'); ?></div>
    </div>
</div>
<div class="modal-footer">
<button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
<button class="submit-btn-inner" type="submit" onclick="postPopupForm('#project_form', '<?= base_url('project/confirm_project_form') ?>');">Submit&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
</div>
<?= form_close(); ?>
