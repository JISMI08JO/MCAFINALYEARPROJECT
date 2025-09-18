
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
<?= form_open(base_url().'Login/ResetUserPwd', 'id="reset_pass_form"') ?>
<?= form_hidden('email', set_value('email', $email)); ?>
<div class="form-group">
<label for="new_password">New Password</label>      
<input class="form-control" name="new_password" placeholder="" type="password"> 
<span class='text-danger'><?= \Config\Services::validation()->getError('new_password'); ?></span> 
</div>

<div class="form-group">
<label for="confirm_password">Confirm Password</label>      
<input class="form-control" name="confirm_password" placeholder="" type="password">
<span class='text-danger'><?= \Config\Services::validation()->getError('confirm_password'); ?></span>    
</div>
    
<button class="submit-btn-inner text-center" type="submit">Change&nbsp;<span class="glyphicon glyphicon-tik"></span></button>
</form>
</div>