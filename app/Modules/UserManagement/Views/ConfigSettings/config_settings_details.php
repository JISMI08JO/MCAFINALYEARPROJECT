<h5 class="text-center"><?= esc($form_title) ?></h5>

<div class="container-fluid" class="w-50">
    <?php if (isset($success_message) && $success_message != ""): ?>
        <div class="alert alert-success text-center" id="success-alert"><?= esc($success_message) ?></div>
    <?php endif; ?>
    
    <div class="confirm-table">
        <div class="text-right">
            <a href="<?= base_url('ConfigSettings/ConfigSettingsForm') ?>">Change Details</a>
        </div>
        <table class="table table-bordered" id="project_table">
            <tbody>
                <tr>
                    <td>Record Per Page <span class="field-hint">(Default Number Of Records display on page)</span></td>
                    <td><?= esc($record_per_page) ?></td>
                </tr>
                <tr>
                    <td>Event Notification Period <span class="field-hint">(days before event notification e-mails send by system )</span></td>
                    <td><?= esc($event_notification_period) ?></td>
                </tr>
                <tr>
                    <td>From Email Name <span class="field-hint">(Use as From name in notification e-mails send by system.)</span></td>
                    <td><?= esc($from_mail_name) ?></td>
                </tr>
                <tr>
                    <td>From Email Id <span class="field-hint">(Use as From email in notification e-mails send by system.)</span></td>
                    <td><?= esc($from_email) ?></td>
                </tr>
                <tr>
                    <td>Change Password Validity <span class="field-hint">(in days)</span></td>
                    <td><?= esc($change_pass_validity) ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script nonce=<?= NONCE ?>>
$("#success-alert").fadeTo(2000, 2000).slideUp(500, function(){
    $("#success-alert").slideUp(1000);
});
</script>
