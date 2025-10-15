<div class="modal-header">
    <h6 class="modal-title"><?= $form_title ?></h6>
</div>
<div class="modal-body">
    <!-- <= form_open('project/submit_project_form', 'id="project_confirm"'); ?> -->
    <?= form_open('project/submit_project_form', ['id' => 'project_confirm']) ?>


    <div class="confirm-table">
        <table class="table table-bordered" id="fees_table">
            <tbody>
                <tr>
                    <td style="width: 30%;">PROJECT NAME</td>
                    <td style="width: 70%;"><?= $project_name ?></td>
                </tr>
                <tr>
                    <td style="width: 30%;">CLIENT NAME</td>
                    <td style="width: 70%;"><?= $client_name ?></td>
                </tr>
                <tr>
                    <td style="width: 30%;">START DATE</td>
                    <td style="width: 70%;"><?= $start_date ?></td>
                </tr>
                <tr>
                    <td style="width: 30%;">END DATE</td>
                    <td style="width: 70%;"><?= $end_date ?></td>
                </tr>
                <tr>
                    <td style="width: 30%;">Amount</td>
                    <td style="width: 70%;"><?= $amount ?></td>
                </tr>
                <tr>
                    <td style="width: 30%;">EMAIL</td>
                    <td style="width: 70%;"><?= $email ?></td>
                </tr>
                <tr>
                    <td style="width: 30%;">REMARK</td>
                    <td style="width: 70%;"><?= $remark ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-footer">
    <button class="submit-btn-inner chng" type="button"
        onclick="postPopupForm('#project_confirm', '<?= base_url('project/view_project_form') ?>');">Change&nbsp;<span
            class="glyphicon glyphicon-pencil"></span></button>
    <button class="submit-btn-inner conf" type="button"
        onclick="postPopupForm('#project_confirm', '<?= base_url('project/submit_project_form') ?>');">Save&nbsp;<span
            class="glyphicon glyphicon-ok"></span></button>
</div>