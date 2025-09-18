<div class="container-fluid" class="w-50">
    <h5 class="text-center"><?= esc($form_title) ?></h5>
    <?php if(session()->getFlashdata('success_message')): ?>
        <div class="alert alert-success text-center" id="success-alert"><?= session()->getFlashdata('success_message') ?></div>
    <?php elseif(session()->getFlashdata('error_message')): ?>
        <div class="alert alert-danger text-center" id="error-alert"><?= session()->getFlashdata('error_message') ?></div>
    <?php endif; ?>

    <?= form_open('Change_password/reset_user_pwd', ['id' => 'reset_pass_form']) ?>

    <div class="form-group">
        <label for="old_password">Old Password</label>
        <input class="form-control" name="old_password" placeholder="Enter your old password" type="password" value="<?= set_value('old_password') ?>">
        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <?php if (isset($errors['old_password'])): ?>
                <div class="field-error"><?= $errors['old_password'] ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="new_password">New Password</label>
        <input class="form-control" name="new_password" type="password" value="<?= set_value('new_password') ?>">
        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <?php if (isset($errors['new_password'])): ?>
                <div class="field-error"><?= $errors['new_password'] ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <input class="form-control" name="confirm_password" type="password" value="<?= set_value('confirm_password') ?>">
        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <?php if (isset($errors['confirm_password'])): ?>
                <div class="field-error"><?= $errors['confirm_password'] ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <button class="btn btn-primary text-center" type="submit">Change&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
    <?= form_close() ?>
</div>

<script nonce=<?=NONCE?>>
$(document).ready(function(){
    $("#success-alert").fadeTo(2000, 2000).slideUp(500, function(){
        $("#success-alert").slideUp(1000);
    });
    $("#error-alert").fadeTo(2000, 2000).slideUp(500, function(){
        $("#error-alert").slideUp(1000);
    });
});

</script>

