<script src="https://www.google.com/recaptcha/api.js?render=<?= SITEKEY ?>"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="text-center">
       <img src="<?= base_url('assets/img/eou-logo.svg') ?>" style="height: 178px;">
</div>
<h5 class="text-center">Enter OTP</h5>

<?php if (session()->getFlashdata('error_message')) : ?>
    <div class="text-center text-danger text-bold">
        <?= session()->getFlashdata('error_message') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success_msg')) : ?>
    <div class="text-center text-success text-bold">
        <?= session()->getFlashdata('success_msg') ?>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <?= form_open(base_url().'Login/manageOTP', ['id' => 'login_form']) ?>
    <input type="hidden" id="user_id" name="user_id" value=<?=$user_id?>>
        <div class="form-group">
            <label for="otp">Enter OTP </label>
            <input class="form-control" name="otp" type="text" value="<?= set_value('otp', '') ?>">
            <span class='text-danger'><?= \Config\Services::validation()->getError('otp'); ?></span>
        </div>
    
        <input type="hidden" id="recaptcha_token" name="recaptcha_token">
        <button class="submit-btn-inner text-center" type="button" data-btncsp="setcsp">Login&nbsp;<span class="glyphicon glyphicon-log-in"></span></button>
        <a href="<?= base_url().'Login/regenerateOTP/'.$user_id ?>" class="forgot-password-link">Resend OTP</a>

    <?= form_close() ?>
</div>

<style nonce="<?= NONCE ?>">
    .text-center {
        margin: 30px auto;
    }
    .content-section { 
        min-height: 600px !important; 
        
    }
    .container-fluid {
        display: table;
        width: 50%;
    }
    .forgot-password-link {
        float: right;
    }
</style>
<script nonce=<?=NONCE?>>
 $(document).ready(function () {
    $("[data-btncsp=setcsp]").click(function () {
        submitFormWithRecaptcha();
    });
       
        });
</script>