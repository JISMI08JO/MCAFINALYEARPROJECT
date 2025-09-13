<div class="text-center" style="margin: 30px auto;"><img src="<?=base_url('assets/img/logo-1.png')?>"></div>
<h5 class=" text-center"><?=$form_title?></h5>    
<?php if (session()->getFlashdata('success_msg')) : ?>
    <div class=" text-center text-success text-bold" style="color:green;">
    <?= session()->getFlashdata('success_msg') ?>
  </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error_message')) : ?>
    <div class=" text-center text-danger text-bold" style="color:red;">
    <?= session()->getFlashdata('error_message') ?>
  </div>
<?php endif; ?> 
<div class="container-fluid" style="display: table;">

<?= form_open(base_url().'Login/ForgotPwd', 'id="forgot_password_form"') ?>

<div class="form-group">
            <label for="username">Username</label>
            <input class="form-control" name="username" placeholder="" type="text" value="<?= set_value('username', '') ?>">
            <span class='text-danger'><?= \Config\Services::validation()->getError('username'); ?></span>
        </div>
<span class='text-danger'><?= \Config\Services::validation()->getError('security_code'); ?></span>   
<button class="submit-btn-inner text-center" type="submit">Send&nbsp;<span class="glyphicon glyphicon-send"></span></button>
</form>
</div>