 
<!-- HEADER/NAVIGATION LINKS STARTS -->    
<div class="container-fluid" id="iwtHeaderNav">
<div class="container padding-LR-0">
<nav id="main-menu" class="navbar navbar-default">
<div class="navbar-header">
<a class="navbar-brand" href="#"><img src="<?=base_url()?>assets/img/eou-logo.svg" alt="IWT logo" class="img-fluid" border="0"></a>
</div>

<div class="collapse navbar-collapse" data-hover="dropdown" data-animations="fadeInDown">
<ul class="nav navbar-nav navbar-right">

<!-- <li class="<=($class_name=="Project")? "active-link" : "" ?>"><a href="<=base_url()?>Project">Project</a></li>   -->
<li class="dropdown <?=($class_name=="User") ? "active-link" : "" ?>">
<a class="dropdown-toggle" data-toggle="dropdown" href="#">Master <i class="fa fa-angle-down" aria-hidden="true"></i></a>
<ul class="dropdown-menu">
<?php if(isPermitted("User", TRUE)){ ?>
<li><a href="<?=base_url()?>User/"> Manage User</a></li>
<li><a href="<?=base_url()?>Vcard/"> QT-WB/Economical</a></li>
<li><a href="<?=base_url()?>StandardCard/">WB/Standard</a></li>
<?php } ?>
</ul>
</li>
<li class="dropdown <?=($class_name=="change_password" || $class_name=="config_settings") ? "active-link" : "" ?>" class="min-width-200">
<a class="dropdown-toggle text-center" data-toggle="dropdown" href="#"><i class="fa fa-user"></i>&nbsp;<?//=$logged_in_user['name']?> <i class="fa fa-angle-down" aria-hidden="true"></i></a>
<ul class="dropdown-menu">
<li><a href="<?=base_url()?>change_password"><span class="glyphicon glyphicon-lock"></span> Change Password</a></li>
<?php if(isPermitted("config_settings", TRUE)){ ?>
<li><a href="<?=base_url()?>ConfigSettings/"><span class="glyphicon glyphicon-wrench"></span> Config Settings</a></li>
<?php } ?>
<li><a href="<?=base_url("Login/Logout")?>"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
</ul> 
</li>
  <!-- <a href="<?=base_url()?>User/Export" class="export-btn">Export</a> -->
</ul>
  
</div>
</nav>
</div>
</div>

<style nonce="<?=NONCE?>">
.export-btn
{
    color:black;
    margin-left: 12px;
    margin-top: 12px;
}
.min-width-200 {
    min-width: 200px;
}
</style>
<!-- HEADER/NAVIGATION LINKS END -->