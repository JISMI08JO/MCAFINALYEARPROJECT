 
<!-- HEADER/NAVIGATION LINKS STARTS -->    
<div class="container-fluid" id="iwtHeaderNav">
<div class="container padding-LR-0">
<nav id="main-menu" class="navbar navbar-default">
<div class="navbar-header">
<a class="navbar-brand" href="<?=base_url()?>">
    <img src="<?=base_url()?>assets/img/eou-logo.svg" alt="WOODLESSWAYS logo" class="img-fluid" border="0">
    <span class="brand-name">WOODLESSWAYS</span>
</a>
</div>

<div class="collapse navbar-collapse" data-hover="dropdown" data-animations="fadeInDown">
<ul class="nav navbar-nav navbar-right header-nav">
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
<li class="dropdown user-dropdown <?=($class_name=="change_password" || $class_name=="config_settings") ? "active-link" : "" ?>">
<a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-user"></i>&nbsp;<?//=$logged_in_user['name']?> <i class="fa fa-angle-down" aria-hidden="true"></i></a>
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
.navbar-brand {
    display: flex;
    align-items: center;
    padding: 10px 15px;
    height: auto;
}

.navbar-brand img {
    height: 40px;
    width: auto;
    margin-right: 15px;
}

.brand-name {
    color: #2c3e50;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin: 0;
    padding: 0;
    text-decoration: none;
    white-space: nowrap;
}

/* Add brand name to page title */
.page-header h1:before {
    content: "WOODLESSWAYS - ";
    font-weight: 700;
    color: #2c3e50;
}

/* Add brand name to small screens */
/* Page title styling */
.page-title {
    text-align: center;
    margin: 20px 0;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 4px;
}

.woodless-title {
    color: #2c3e50;
    font-size: 24px;
    font-weight: 600;
    margin: 0;
    padding: 0;
}

.woodless-title:before {
    content: "WOODLESSWAYS - ";
    font-weight: 700;
    color: #2c3e50;
}

@media (max-width: 768px) {
    .brand-name {
        font-size: 20px;
    }
    
    .navbar-brand img {
        height: 32px;
    }
    
    .woodless-title {
        font-size: 20px;
    }
}

.header-nav {
    margin-right: 50px !important;
}

.navbar-nav > li {
    margin-left: 0;
    position: relative;
}

.navbar-nav > li > a {
    padding: 15px 10px;
}

.dropdown-menu {
    position: absolute;
    display: none;
    min-width: 200px;
    background: #fff;
    border: 1px solid rgba(0,0,0,.15);
    border-radius: 4px;
    box-shadow: 0 6px 12px rgba(0,0,0,.175);
    z-index: 1000;
    overflow: visible !important;
    max-height: unset !important;
    height: auto !important;
}

.dropdown-menu > li {
    display: block;
    width: 100%;
}

.dropdown-menu > li > a {
    display: block;
    padding: 8px 20px;
    clear: both;
    font-weight: 400;
    line-height: 1.42857143;
    color: #333;
    white-space: normal;
    word-wrap: break-word;
}

.dropdown.open .dropdown-menu,
.user-dropdown.open .dropdown-menu {
    display: block;
}

/* Force positioning */
.navbar-nav .dropdown .dropdown-menu {
    left: 0 !important;
    right: auto !important;
    position: absolute !important;
    float: none !important;
    transform: none !important;
}

.navbar-nav .user-dropdown .dropdown-menu {
    left: auto !important;
    right: 0 !important;
}
    z-index: 1000;
}

.export-btn {
    color: black;
    margin-left: 12px;
    margin-top: 12px;
}
}
</style>
<script>
$(document).ready(function(){
    // Handle dropdown toggle
    $('.dropdown-toggle').click(function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Close other dropdowns
        $('.dropdown, .user-dropdown').not($(this).parent()).removeClass('open');
        
        // Toggle current dropdown
        $(this).parent().toggleClass('open');
    });

    // Close dropdowns when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.dropdown, .user-dropdown').length) {
            $('.dropdown, .user-dropdown').removeClass('open');
        }
    });
});
</script>
<!-- HEADER/NAVIGATION LINKS END -->