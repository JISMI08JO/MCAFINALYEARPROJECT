<div class="modal-header">
    <h6 class="modal-title"><?= $form_title ?></h6>
</div>
<div class="modal-body">
    <?= form_open('Project/Confirm_project_image_form', ['id' => 'project_form']) ?>
    <?= form_hidden('id', set_value('id', $id)) ?>

    <div class="form-group">
        <label for="files">Project Documents</label>
        <input type="file" class="form-control" id="files" name="files">
        <div class="field-error"><?= \Config\Services::validation()->getError('files') ?></div>
        <span class="field-hint">Filename should contain only <strong>alphabets, numbers, _(underscore), and
                -(dash)</strong> to avoid improper uploading.<br>
            Allowed file types are <strong>PDF</strong> and allowed file size is max <strong>200kb</strong>.
        </span>

        <?php if (is_array($files) && count($files) > 0): ?>
            <p>View Previously Uploaded Graphics</p>
            <?php foreach ($files as $doc_file): ?>
                <img alt="project Image" class="img-responsive"
                    src="<?= base_url('uploads/' . $doc_file) ?>" style="max-height: 200px;">
            <?php endforeach; ?>
            <input type="hidden" name="prev_file" id="prev_file" value='<?= json_encode($files) ?>'>
        <?php endif; ?>
    </div>

    <div class="modal-footer">
        <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
        <button class="submit-btn-inner" type="button" onclick="postUploadprojectimgForm('<?= base_url('Project/Confirm_project_image_form') ?>');">Submit&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
    </div>
</div>
