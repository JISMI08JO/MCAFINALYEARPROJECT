
<div class="text-center" style="margin: 30px auto;"><img src="<?=base_url('assets/img/logo.png')?>"></div>
<h5 class=" text-center"><?=$form_title?></h5>    
<?php if(isset($error_message)): ?>
    <div class="text-center"><?=$error_message?></div>
<?php endif; ?>
<div class="container-fluid" style="display: table;">

<?= form_open(base_url().'login/change_user_pwd/', 'id="change_pass_form"') ?>

<div class="form-group">
<label for="old_password">Old Password</label>      
<input class="form-control" name="old_password" placeholder="" type="password">
<span class='text-danger'><?= \Config\Services::validation()->getError('old_password'); ?></span>
</div>
    
<div class="form-group">
<label for="new_password">New Password</label>      
<input class="form-control" name="new_password" placeholder="" type="password">
<span class='text-danger'><?= \Config\Services::validation()->getError('new_password'); ?></span>
</div>

<div class="form-group">
<label for="confirm_password">Confirm Password</label>      
<input class="form-control" name="confirm_password" placeholder="" type="password">
<span class='text-danger'><?= \Config\Services::validation()->getError('confirm_passwor'); ?></span>   
</div>
    
<div class="form-group">
<label for="password">Security Code</label>          
<input class="form-control" placeholder="" name="security_code" type="text" style="width:30%;display: inline-block;">    
&nbsp;&nbsp;<?//=$captcha['image']?>  
</div>   
<span class='text-danger'><?= \Config\Services::validation()->getError('security_code'); ?></span>    
<button class="submit-btn-inner text-center" type="submit">Change&nbsp;<span class="glyphicon glyphicon-tik"></span></button>
</form>
</div>