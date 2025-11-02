<?php include("../ezycrd-files/includes/config.php"); ?>
<!doctype html>
<html>
<head>
    <title>{{NAME}} - {{DESIGNATION}}</title>
    <meta name="title" content="{{NAME}} - {{DESIGNATION}}" />
    <meta name="description" content="" />
    <?php include(S_INCLUDESPATH . "head.php"); ?>

    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");:root{--primary:{{MAIN_COLOR}};--secondary:{{SECOND_COLOR}};--light:#eaf2f8;--dark:#000000;--white:#ffffff;--bordercolor:#DB291C;--text:#363636;}body{font-family:"Poppins",sans-serif!important;font-size:15px;line-height:160%;color:var(--dark);background:var(--white);background-size:cover;background-attachment:fixed;box-sizing:border-box;margin:auto;display:block;position:relative}body::before{position:absolute;top:0;left:0;height:100%;content:"";width:100%}#business-card{max-width:400px;padding:10px 0 0 0;margin:auto;display:block;position:relative;margin-bottom:30px;bottom:30px}.main-card-sec{position:relative;margin-top:15px;overflow:hidden}
    </style>
</head>
<body>
    <article id="business-card" class="mb-2">
        <!-- Contact Details section start -->
        <section class="pt-0 m-0">
            <div class="container img-container d-flex align-items-center justify-content-center">
                <div class="flex-container">
                    <div class="flex-item">
                        <img src="<?= S_IMGPATH ?>{{LOGO}}" alt="Logo" class="img-fluid logo">
                    </div>
                    <div class="flex-item">
                        <h1 class="text-center text-black">{{NAME}}</h1>

                    </div>
                    <div class="flex-item">
                        <p class="subtitle text-center text-black mb-0 opacity-75">{{DESIGNATION}}</p>
                    </div>
                    <div class="flex-item">
                        <img src="<?= S_IMGPATH ?>{{PROFILE}}" alt="Profile Image" class="profile-img">
                    </div>
                </div>
            </div>
            <div class="profile-divider"></div>
            <div class="contact-details-sec pb-4 pt-5">
                <div class="container position-relative">
                    <div id="icon-bg"></div>
                    <div class="contact-details-with-icon">
                        <div class="icon phone"><a href="tel:{{PHONE}}"><img src="../ezycrd-files/images/cd_layout_4/call.svg" class="p-1" alt="Cell Number"></a></div>
                        <div class="content"><a href="tel:{{PHONE}}">{{PHONE}}</a></div>
                    </div>
                    <div class="contact-details-with-icon">
                        <div class="icon email"><a href="mailto:info@example.com"><img src="../ezycrd-files/images/cd_layout_4/email.svg" class="p-1" alt="Email"></a></div>
                        <div class="content"><a href="mailto:info@example.com">{{EMAIL}}</a></div>
                    </div>
                    <div class="contact-details-with-icon">
                        <div class="icon address"><a href="{{MAP_LINK}}" target="_blank"><img src="../ezycrd-files/images/cd_layout_4/direction-icon.svg" class="p-1" alt="Location"></a></div>
                        <div class="content address-content"><a href="{{MAP_LINK}}" target="_blank">{{ADDRESS}}</a></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact Details section ends -->
        <style>
          h1,p.subtitle{font-style:normal}.contact-details-sec .container,h1{z-index:999;position:relative}.contact-details-sec .container,.img-container,.logo,.profile-divider,.profile-img,h1{position:relative}.img-container{background-image:url(../ezycrd-files/images/{{BACKGROUND_IMG_1}});background-size:100%;background-position:top center;background-repeat:no-repeat;top:19px;height:420px;background-color:var(--primary)}.flex-container{display:flex;flex-direction:column;justify-content:center;align-items:center;height:350px;width:300px;background-size:cover;background-position:center}#icon-bg,.profile-divider{background:var(--secondary)}.flex-item h1{font-size:18px;line-height:.5}.flex-item p,h1{font-size:15px}.logo{width:112px;height:108px;bottom:50px}h1{font-weight:700;line-height:25px;margin:16px 0 0;text-align:left;text-transform:uppercase;letter-spacing:0!important}.profile-img{width:90px;height:161px;bottom:5px}p.subtitle{text-align:center;line-height:150%;letter-spacing:.05em;position:absolute;font-weight:400;font-size:14px;color:#000;top:205px;left:50%;transform:translateX(-50%);text-wrap:nowrap}.profile-divider{height:8px;top:13px;width:100%}.contact-details-sec{background-color:var(--primary)}.contact-details-sec .contact-details-with-icon{color:var(--dark);display:block;margin-bottom:10px;margin-left:5px;padding-right:15px;overflow:hidden;position:relative}.contact-details-sec .contact-details-with-icon .icon{display:flex;align-items:center;float:left;margin-right:5px;border-radius:50px}.contact-details-sec .contact-details-with-icon .icon a,.contact-details-sec .contact-details-with-icon .icon img{margin:auto;display:block}.contact-details-sec .contact-details-with-icon .content{margin-left:40px}.contact-details-sec .contact-details-with-icon .content a{color:var(--dark);text-decoration:none;word-break:break-word;font-weight:400;margin-bottom:0;line-height:160%}@media (min-width:568px){.contact-details-sec .contact-details-with-icon .content a{font-size:15px}}.content.address-content{overflow:hidden}#icon-bg{border-radius:20px;width:28px;height:138px;position:absolute;top:-18px;left:15px;z-index:-1}
        </style>
        <!-- Connect Now section starts -->
        <section class="pb-3 mb-0 bg-white" id="connect-sec">
            <h3 class="text-center d-block mx-auto my-2">Connect Now</h3>
            <div class="p-0 position-relative" id="connect-links">
                <ul>
                    <li><a href="{{VCFNAME}}.vcf" download><img class="img-fluid rounded-circle me-2" src="../ezycrd-files/images/cd_layout_4/user-circle-plus-icon.svg" alt="Add To Contact">Add to PhoneBook</a></li>
                    <li><a href="whatsapp.php" target="_blank"><img src="../ezycrd-files/images/cd_layout_4/whatsapp-icon.svg" alt="whatsapp" title="whatsapp" class="me-2"><span>Whatsapp Chat</span></a></li>
                     {{MAP_LINK_SECTION}}
                     {{WEBSITE_SECTION}}                 
                </ul>
            </div>
        </section>
        <!-- Connect Now section ends -->
        <style>
          section#connect-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--primary);margin-top:15px;overflow:hidden}section#connect-sec h3{color:var(--secondary)!important;font-size:18px;font-style:normal;font-weight:600;line-height:25px}section#connect-sec #connect-links{position:relative;background:var(--primary);padding:20px 0 10px;right:0;width:100%}section#connect-sec #connect-links ul li{display:block;padding:8px 10px 8px 36px;margin:10px 0;border:1px solid var(--bordercolor);border-radius:5px;color:var(--white);list-style:none;width:100%}@media (max-width:358px){section#connect-sec #connect-links ul li{width:100%}}section#connect-sec #connect-links ul li a img{display:inline-block;width:auto;height:21px;font-size:15px;border-radius:50%}section#connect-sec #connect-links ul li a span{display:inline-block;color:var(--dark);font-weight:500;font-size:14px}section#connect-sec #connect-links ul li:last-child{width:100%}section#connect-sec #connect-links ul li a{text-decoration:none;color:var(--dark);font-weight:500}ol,ul{list-style:none;padding:0;margin:0}
        </style>
        <!-- About us section start -->
        <?php include(S_INCLUDESPATH . "au.php"); ?>

        <!-- About us section end -->

        <!-- Product-services section start -->
        <?php include(S_INCLUDESPATH . "ps.php"); ?>

    <!-- Product-services section end -->

    <!-- Downloads section Starts here -->
      <!-- Downloads section Starts here -->
           <section class="main-card-sec pb-3 mb-0" id="download-sec">
            <h3 class="text-center d-block mx-auto my-2">Downloads</h3>
             {{DOWNLOAD_LINKS}}     
          </section>
         <!-- Downloads  section ends here -->
    <!-- Downloads  section ends here -->
    <style>
   .btn,.btn a{color:var(--white)}section#download-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--light)}section#download-sec h3{color:var(--secondary)!important;font-size:18px;font-style:normal;font-weight:600;line-height:25px}.btn{background-color:var(--primary);border:none;padding:12px 30px;cursor:pointer;font-size:20px;width:100%;border-radius:10px}.btn:hover{background-color:var(--secondary)}a{text-decoration:none}
    </style>

    <!-- Social media links section starts here -->
     <section class="mb-3 " id="social-link">
        <div class="container ">
            <div class="social-link-sec">
               {{SOCIAL_MEDIA_SECTION}}
            </div>
        </div>
    </section>
  
    <!-- Social media links section ends here -->
    <style>
       #social-link{padding:12px 0;background:var(--secondary);border-top:5px solid var(--primary);border-bottom:5px solid var(--primary);position:relative;margin-top:15px;overflow:hidden}.social-link-sec{display:flex;align-items:center;position:relative;z-index:999}.social-link-sec div{width:35px;height:35px;margin:15px auto;display:block;border-radius:50px;display:flex;align-items:center}.social-link-sec a{color:var(--dark);margin:auto;display:block}.social-link-sec img{width:50px!important;position:relative;z-index:10;border-radius:50%}
    </style>

    <!-- By ezycrd section links  starts here -->
    <section class="p-0 mb-4 text-right" id="ezycrd-link">
        <a href="https://www.ezycrd.com/" class="transprent-btns text-white mb-4" target="_blank"><small>By <span>ezycrd.com</span></small> </a>
    </section>
    <!-- By ezycrd section links ends here -->
    <style>
       #ezycrd-link{width:100%;display:flex;align-items:center;justify-content:end}#ezycrd-link .transprent-btns{padding:3px 20px;font-size:12px;font-weight:500;background:0 0;border:0;color:var(--dark)!important;outline:0;transition:ease-in-out}
    </style>
</article>

    <!--footer starts here-->
    <footer>
        <!-- navbar section starts here -->
        <div class="footer-box-sec">
            <article id="business-card">
                <div class="main-card-sec bg-transparent">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link" href="{{VCFNAME}}.vcf" download> <img src="../ezycrd-files/images/cd_layout_4/user-circle-plus-icon.svg" class="me-2" alt="Save Contact" title="Save Contact"> Add to Phonebook</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="whatsapp.php" target="_blank"> <img src="../ezycrd-files/images/cd_layout_4/whatsapp-icon.svg" class="me-2" alt="WhatsApp Chat" title="WhatsApp Chat"><span>Chat<span></a>
                        </li>
                    </ul>
                </div>
            </article>
        </div>
        <!-- navbar section ends here -->
        <style>
      .footer-box-sec{background-color:var(--primary);width:100%;position:fixed;bottom:0;z-index:9999;margin-top:10px}.footer-box-sec #business-card{padding:0;position:relative;margin-bottom:0}.footer-box-sec #business-card .main-card-sec{overflow:hidden!important}.footer-box-sec .main-card-sec{position:relative;background:var(--primary)!important;padding:0;margin-top:0;overflow:hidden;top:30px}@media (min-width:331px) and (max-width:400px){.footer-box-sec .main-card-sec .nav{margin:0 10px}}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:scroll;overflow-y:hidden}.footer-box-sec .main-card-sec .nav{display:flex;align-items:end;margin:0 auto!important;display:flex;align-items:end;max-width:400px;justify-content:center}@media (min-width:600px){.footer-box-sec #business-card{max-width:600px!important}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:hidden;overflow-y:hidden}}.footer-box-sec .main-card-sec .nav li a{color:var(--dark)!important;font-size:13px;width:-moz-max-content;width:fit-content;font-weight:400;padding:.5rem 15px;margin:10px 6px;background:var(--white)}.footer-box-sec .main-card-sec .nav li a img{margin:auto;height:auto;width:22px;-o-object-fit:contain;object-fit:contain}
        </style>
        <!-- share section starts here -->
        <div class="share">
            <div class="share__header">
                <div class="plus"><img src="../ezycrd-files/images/cd_layout_4/share.svg" alt="" /></div>
            </div>
            <div class="share__content ">
                <div class="a2a_kit a2a_kit_size_32 a2a_default_style">
                    <div class="item"><a class="a2a_button_whatsapp"></a>
                    </div>
                    <div class="item"><a class="a2a_button_email"></a>
                    </div>
                    <div class="item"><a class="a2a_button_sms"></a>
                    </div>
                    <div class="item"><a class="a2a_button_copy_link"></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- share section ends here -->
        <style>
     .share{max-width:45px;width:100%;overflow:hidden;position:fixed;bottom:15%;right:4%;background:#f9f9f9;border-radius:20px;box-shadow:0 0 16px 7px rgba(0,0,0,.1);transition:.3s;height:47px;z-index:999}.share .share__header{padding:10px;display:flex;justify-content:space-between;align-items:center}.share .share__header .plus{display:inline-block;padding:0;border-radius:50%;width:25px;height:25px;text-align:center;cursor:pointer}.share .share__content{padding:0 5px}.share .share__content .item{opacity:1;display:flex;align-items:center;margin:15px 0;transform:translateX(-150%)}.share .share__content .item.reveal{transition:transform .3s;transform:translateX(0)}
        </style>
        <script>
            var a2a_config = a2a_config || {};
            a2a_config.onclick = 1;
        </script>
        <script async src="https://static.addtoany.com/menu/page.js"></script>
    </footer>
    <!-- footer ends here -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script>
        var ShareModule = (function() {
            var $el = $(".share"),
                $plus = $el.find(".plus"),
                $header = $el.find(".share__header"),
                $content = $el.find(".share__content"),
                $contentitem = $el.find(".item");
            togglestatus = false;

            $plus.on("click", reveal);

            function reveal() {
                togglestatus = !togglestatus;
                if (togglestatus) {
                    var heightVal = parseInt($el.css("height")) + $content.outerHeight() + 30;
                    $plus.addClass("rotate");
                    $(".item").each(function(index) {
                        var elem = this;
                        (function(i, elem) {
                            setTimeout(function() {
                                $(elem).addClass("reveal");
                            }, i * 150);
                        })(index, elem);
                    });

                    $header.addClass("active");
                    $el.css("height", heightVal + "px");
                } else {
                    $header.removeClass("active");
                    $(".item").removeClass("reveal");
                    $plus.removeClass("rotate");
                    $el.css("height", "47px");
                }
            }
        })();
    </script>
</body>
</html>