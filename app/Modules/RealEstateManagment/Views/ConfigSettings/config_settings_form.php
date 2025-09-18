<h5 class="text-center"><?= esc($form_title) ?></h5>

<?php if (isset($error_message)): ?>
    <div class="field-error">
        <p class="text-center"><?= esc($error_message) ?></p>
    </div>
<?php endif; ?>

<div class="container-fluid" class="w-30">

<?= form_open(base_url('ConfigSettings/SubmitConfigSettings'), ['id' => 'config_settings']) ?>

    <div class="form-group">
        <label for="record_per_page">Record Per Page <span class="field-hint">(Default Number Of Records display on page)</span></label>
        <input class="form-control" name="record_per_page" placeholder="" type="text" value="<?= set_value('record_per_page', $record_per_page) ?>">
        <span class='text-danger'><?= \Config\Services::validation()->getError('record_per_page') ?></span>
    </div>

    <div class="form-group">
        <label for="from_mail_name">From Email Name <span class="field-hint">(Use as From name in notification e-mails send by system.)</span></label>
        <input class="form-control" name="from_mail_name" placeholder="" type="text" value="<?= set_value('from_mail_name', $from_mail_name) ?>">
        <span class='text-danger'><?= \Config\Services::validation()->getError('from_mail_name') ?></span>
    </div>

    <div class="form-group">
        <label for="from_email">From Email Id <span class="field-hint">(Use as From email in notification e-mails send by system.)</span></label>
        <input class="form-control" name="from_email" placeholder="" type="text" value="<?= set_value('from_email', $from_email) ?>">
        <span class='text-danger'><?= \Config\Services::validation()->getError('from_email') ?></span>
    </div>

    <div class="form-group">
        <label for="change_pass_validity">Change Password Validity <span class="field-hint">(in days)</span></label>
        <input class="form-control" name="change_pass_validity" placeholder="" type="text" value="<?= set_value('change_pass_validity', $change_pass_validity) ?>">
        <span class='text-danger'><?= \Config\Services::validation()->getError('change_pass_validity') ?></span>
    </div>

    <button class="submit-btn-inner text-left" type="button" data-btncsp="setconf">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
    <button class="submit-btn-inner" type="submit">Change&nbsp;<span class="glyphicon glyphicon-ok"></span></button>

<?= form_close() ?>
</div>
<script nonce=<?=NONCE?>>
 $(document).ready(function () {
    $("[data-btncsp=setconf]").click(function () {
        window.location = '<?= base_url('ConfigSettings') ?>'
    });
       
    });
</script>