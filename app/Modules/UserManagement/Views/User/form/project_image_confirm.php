<div class="modal-header">
    <h6 class="modal-title"><?= esc($form_title) ?></h6>
</div>
<div class="modal-body">
    <?= form_open('project/Submit_project_image_form', ['id' => 'project_confirm']) ?>
    <div class="confirm-table">
        <table class="table table-bordered" id="fees_table">
            <tbody>
                <tr>
                    <td style="width: 30%">Project Documents</td>
                    <td style="width: 70%">
                        <?php if (!empty($files)): ?>
                            <?php foreach ($files as $file_path): ?>
                                <?php
                                $file_name = basename($file_path); // Extract file name from path
                                $file_url = base_url('uploads/' . $file_name);
                                ?>
                               <object data="<?= $file_url ?>" type="application/pdf" style="max-height: 200px; width:100%">
                                    <embed src="<?= $file_url ?>" type="application/pdf" style="max-height: 200px; width:100%">
                                </object>


                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No PDF files uploaded.</p>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="modal-footer">
    <button class="submit-btn-inner chng" type="button"
        onclick="postPopupForm('#project_confirm', '<?= base_url('Project/View_project_image_form') ?>');">Change&nbsp;<span
            class="glyphicon glyphicon-pencil"></span></button>
    <button class="submit-btn-inner conf" type="button"
        onclick="postPopupForm('#project_confirm', '<?= base_url('Project/Submit_project_image_form') ?>');">Save&nbsp;<span
            class="glyphicon glyphicon-ok"></span></button>
</div>
