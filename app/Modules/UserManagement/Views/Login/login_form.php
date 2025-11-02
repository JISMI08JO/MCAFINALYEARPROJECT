<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="text-center">
    <img src="<?= base_url('assets/img/eou-logo.svg') ?>" style="height: 178px;">
    <h2 class="brand-name">WOODLESSWAYS</h2>
</div>
<h5 class="text-center">LOGIN</h5>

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
    <?= form_open(base_url().'Login/LoginToSystem', ['id' => 'login_form']) ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input class="form-control" name="username" type="text" value="<?= set_value('username', '') ?>">
            <span class='text-danger'><?= \Config\Services::validation()->getError('username'); ?></span>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input class="form-control" name="password" type="password">
            <span class='text-danger'><?= \Config\Services::validation()->getError('password'); ?></span>
        </div>
        <button class="submit-btn-inner text-center" type="submit">Login&nbsp;<span class="glyphicon glyphicon-log-in"></span></button>
        <a href="<?= base_url().'Login/ForgotPasswordForm' ?>" class="forgot-password-link">Forgot Password</a>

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
    .brand-name {
        color: #2c3e50;
        font-size: 28px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin: 15px 0 30px;
        padding: 0;
    }
    .forgot-password-link {
        float: right;
    }
</style>
