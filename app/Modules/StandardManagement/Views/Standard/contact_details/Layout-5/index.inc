 <?php include("../ezycrd-files/includes/config.php"); ?>
 <!doctype html>
 <html>
 <head>
     <title>{{NAME}}  - {{DESIGNATION}}</title>
     <meta name="title" content="{{NAME}} - {{DESIGNATION}}" />
     <meta name="description" content=" " />
     <?php include(S_INCLUDESPATH . "head.php"); ?>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
     <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap');:root{--primary:{{MAIN_COLOR}};--secondary:{{SECOND_COLOR}};--tertiary:{{THIRD_COLOR}};--light:#f7e7ff;--dark:#000000;--bodybg:#d4cfcf;--headline:#112d7f;--primarybg:#d1d9f2;--white:#ffffff;--secondarybg:#59151a;--lightbg:#d8d8d8;--midline:#4062ca;--background:#FEF482}body{font-family:"Plus Jakarta Sans",sans-serif!important;font-size:16px;color:var(--dark);background:var(--bodybg);background-size:cover;background-attachment:fixed;box-sizing:border-box;margin:auto;display:block;position:relative}body::before{position:absolute;top:0;left:0;height:100%;content:"";width:100%}#business-card{max-width:400px;padding:10px 10px 0 10px;margin:auto;display:block;position:relative;margin-bottom:30px;background-repeat:repeat}.main-card-sec{position:relative;margin-top:15px;overflow:hidden}
    </style>
 </head>
 <body>
     <article id="business-card" class="mb-2">
         <!-- Contact Details section start -->
         <section class="pt-0 m-0" id="contact-sec">
             <div class="main-content-box mt-3">
                 <div class="container">
                     <img src="<?= S_IMGPATH ?>{{LOGO}}" alt="Logo" class="img-fluid mx-auto d-block image-logo">
                     <img src="<?= S_IMGPATH ?>{{PROFILE}}" alt="Profile" class="img-fluid mx-auto d-block profile-photo">
                     <div class="name-bg text-center fw-bold" id="cd-name">
                        <p class="mb-0 text-end me-3">{{NAME}}</p></div>

                     <p class="subtitle">{{DESIGNATION}}</p>
                 </div>
                 <div id="profileSection" class="contact-details-sec">
                     <div class="container">
                         <div id="icon-bg"></div>
                         <div class="contact-details-with-icon mb-1">
                             <div class="icon phone"><a href="tel:{{PHONE}}"><img src="../ezycrd-files/images/cd_layout_5/call-n.svg" class="p-1" alt="Cell Number"></a></div>
                             <div class="content"><a href="tel:{{PHONE}}">{{PHONE}}</a></div>
                         </div>
                         <div class="contact-details-with-icon">
                             <div class="icon email"><a href="mailto:info@example.com"><img src="../ezycrd-files/images/cd_layout_5/email-n.svg" class="p-1" alt="Email"></a></div>
                             <div class="content"><a href="mailto:info@example.com">{{EMAIL}}</a></div>
                         </div>
                         <div class="contact-details-with-icon">
                             <div class="icon address"><a href="{{MAP_LINK}}" target="_blank"><img src="../ezycrd-files/images/cd_layout_5/location.svg" class="p-1" alt="Location"></a></div>
                             <div class="content address-content"><a href="{{MAP_LINK}}" target="_blank">{{ADDRESS}}</a></div>
                         </div>
                     </div>
                 </div>
             </div>
         </section>
         <!-- Contact Details section ends -->
        <style>
       #contact-sec{position:relative;background:url(../ezycrd-files/images/{{BACKGROUND_IMG_1}}) no-repeat;border-bottom:10px solid var(--secondary);margin-top:15px;overflow:hidden}#contact-sec .contact-details-sec .container{position:relative;bottom:34px;z-index:999}#contact-sec .contact-details-sec .contact-details-with-icon{color:var(--dark);display:block;margin-bottom:14px;margin-left:5px;padding-right:15px;overflow:hidden;position:relative}#contact-sec .contact-details-sec .contact-details-with-icon .icon{display:flex;align-items:center;float:left;margin-right:5px;border-radius:50px}#contact-sec .contact-details-sec .contact-details-with-icon .icon a,#contact-sec .contact-details-sec .contact-details-with-icon .icon img{margin:auto;display:block}#contact-sec .contact-details-sec .contact-details-with-icon .content{margin-left:40px}#contact-sec .contact-details-sec .contact-details-with-icon .content a{font-size:14px;color:var(--white);text-decoration:none;word-break:break-word;font-weight:400}.image-logo{position:relative;right:20%}.profile-photo{max-width:116px;position:relative;left:26%;top:21px}#icon-bg,.name-bg{position:absolute}#cd-name{position:relative;bottom:68px;left:10%;color:var(--primary)}.name-bg{background-color:var(--secondary);width:54%;margin-left:-55px;border-radius:10px;top:-38px;bottom:213px}p.subtitle{font-style:normal;text-align:left;line-height:150%;letter-spacing:.05em;position:relative;bottom:33px;left:0;font-weight:400;font-size:10px;color:var(--secondary)}#profileSection .address-content{font-size:12px;color:var(--white);text-decoration:none;word-break:break-word;font-weight:400;line-height:18px!important}#icon-bg{border-radius:20px 20px 36px 2px;background:var(--tertiary);border:0 solid var(--tertiary);width:28px;height:138px;top:-10px;left:16px;z-index:-1}
        </style>
        <!-- Connect Now section starts -->
        <section class="pb-3 mb-0" id="connect-sec">
            <h3 class="text-center d-block mx-auto my-2">Connect Now</h3>
            <div class="main-card-sec p-0 position-relative" id="connect-links">
                <ul>
                    <li><a href="{{VCFNAME}}.vcf" download><img class="img-fluid rounded-circle me-2" src="../ezycrd-files/images/cd_layout_5/user-circle-plus-icon.svg" alt="Add To Contact">Add to PhoneBook</a></li>
                    <li><a href="whatsapp.php" target="_blank"><img src="../ezycrd-files/images/cd_layout_5/whatsapp-icon.svg" alt="whatsapp" title="whatsapp" class="me-2"><span>Whatsapp Chat</span></a></li>
                     {{MAP_LINK_SECTION}}
                     {{WEBSITE_SECTION}}              
                </ul>
            </div>
        </section>
        <!-- Connect Now section ends -->
        <style>
         section#connect-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--white);margin-top:15px;overflow:hidden}section#connect-sec h3{color:var(--primary)!important;font-size:23px;font-style:normal;font-weight:650;line-height:25px}section#connect-sec #connect-links{position:relative;background:var(--white);padding:20px 0 10px;right:0;width:100%}section#connect-sec #connect-links ul li{display:block;padding:8px 10px 8px 36px;margin:10px 0;border:1px solid var(--primary);border-radius:5px;color:var(--white);list-style:none;width:100%}@media (max-width:358px){section#connect-sec #connect-links ul li{width:100%}}section#connect-sec #connect-links ul li a img{display:inline-block;width:auto;height:21px;font-size:15px;border-radius:50%;box-shadow:0 4px 4px 0 rgba(0,0,0,.25)}section#connect-sec #connect-links ul li:last-child{width:100%}section#connect-sec #connect-links ul li a{text-decoration:none;color:var(--dark);font-weight:500}ol,ul{list-style:none;padding:0;margin:0}
        </style>
        <!-- About us section start -->
        <?php include(S_INCLUDESPATH . "au.php"); ?>

    <!-- About us section end -->
          
        <!-- Product-services section start -->
         <?php include(S_INCLUDESPATH . "ps.php"); ?> 
        <!-- Product-services section end -->

           <!-- Downloads section Starts here -->
            <section class="main-card-sec pb-3 mb-0" id="download-sec">
            <h3 class="text-center d-block mx-auto my-2 mb-3">Downloads</h3>
              {{DOWNLOAD_LINKS}}         
             </section>
         <!-- Downloads  section ends here -->
            <style>
                .btn,.btn a{color:var(--white)}section#download-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background: var(--secondary)}section#download-sec h3{color:black!important;font-size:18px;font-style:normal;font-weight:600;line-height:25px}.btn{background-color:var(--primary);border:none;padding:12px 30px;cursor:pointer;font-size:20px;width:100%;border-radius:10px}.btn:hover{background-color:var(--secondary)}a{text-decoration:none}
            </style>
         <!-- Social media links section starts here -->
         <section class="main-card-sec mb-3 " id="social-link">
             <div class="container ">
                 <div class="social-link-sec">
                    {{SOCIAL_MEDIA_SECTION}}
                 </div>
             </div>
         </section>
       
         <!-- Social media links section ends here -->
          <style>
           #social-link{padding:12px 0;background:var(--primary)}.social-link-sec{display:flex;align-items:center;position:relative;z-index:999}.social-link-sec div{width:35px;height:35px;margin:15px auto;display:block;border-radius:50px;display:flex;align-items:center}.social-link-sec a{color:var(--dark);margin:auto;display:block}.social-link-sec img{width:50px!important;position:relative;z-index:10;border-radius:50%;box-shadow:0 4px 4px 0 rgba(0,0,0,.25)}
          </style>
         <!-- By ezycrd section links  starts here -->
         <section class="p-0 mb-5 text-right" id="ezycrd-link">
             <a href="https://www.ezycrd.com/" class="transprent-btns text-white mb-4" target="_blank"><small>By <span>ezycrd.com</span></small> </a>
         </section>
         <!-- By ezycrd section links ends here -->
          <style>
           #ezycrd-link{width:100%;display:flex;align-items:center;justify-content:end}a{text-decoration:none}#ezycrd-link .transprent-btns{padding:3px 20px;font-size:15px;font-weight:500;background:0 0;border:0;color:var(--dark)!important;outline:0;transition:ease-in-out}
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
                             <a class="nav-link" href="{{VCFNAME}}.vcf" download> <img src="../ezycrd-files/images/cd_layout_5/user-circle-plus-icon.svg" class="me-2" alt="Save Contact" title="Save Contact"> Add to phonebook</a>
                         </li>
                         <li class="nav-item">
                             <a class="nav-link" href="whatsapp.php" target="_blank"> <img src="../ezycrd-files/images/cd_layout_5//whatsapp-icon.svg" class="me-2" alt="WhatsApp Chat" title="WhatsApp Chat"><span>Chat<span></a>
                         </li>
                     </ul>
                 </div>
             </article>
         </div>
            <style>
         .footer-box-sec{background-color:var(--primary);width:100%;position:fixed;bottom:0;z-index:9999;margin-top:10px}.footer-box-sec #business-card{padding:0;position:relative;margin-bottom:0}.footer-box-sec #business-card .main-card-sec{overflow:hidden!important}.footer-box-sec .main-card-sec{position:relative;background:var(--primary)!important;padding:0;margin-top:0;overflow:hidden}@media (min-width:331px) and (max-width:400px){.footer-box-sec .main-card-sec .nav{margin:0 10px}}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:scroll;overflow-y:hidden}.footer-box-sec .main-card-sec .nav{display:flex;align-items:end;margin:0 auto!important;display:flex;align-items:end;max-width:400px;justify-content:center}@media (min-width:600px){.footer-box-sec #business-card{max-width:600px!important;overflow:hidden}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:hidden;overflow-y:hidden}}.footer-box-sec .main-card-sec .nav li a{color:var(--dark)!important;font-size:16px;width:-moz-max-content;width:fit-content;font-weight:400;padding:.5rem 15px;margin:10px 6px;background:var(--white)}.footer-box-sec .main-card-sec .nav li a img{margin:auto;height:auto;width:22px;-o-object-fit:contain;object-fit:contain}
            </style>
            <!-- share section starts here -->
            <div class="share">
                <div class="share__header">
                    <div class="plus"><img src="../ezycrd-files/images/cd_layout_5/share.svg" alt="" /></div>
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
          .share{max-width:45px;width:100%;overflow:hidden;position:fixed;bottom:15%;right:4%;background:var(--white);border-radius:20px;box-shadow:0 0 16px 7px rgba(0,0,0,.1);transition:.3s;height:47px;z-index:999}.share .share__header{padding:10px;display:flex;justify-content:space-between;align-items:center}.share .share__header .plus{display:inline-block;padding:0;border-radius:50%;width:25px;height:25px;text-align:center;cursor:pointer}.share .share__content{padding:0 5px}.share .share__content .item{opacity:1;display:flex;align-items:center;margin:15px 0;transform:translateX(-150%)}.share .share__content .item.reveal{transition:transform .3s;transform:translateX(0)}
          </style>
          <script>
            var a2a_config = a2a_config || {};
            a2a_config.onclick = 1;
          </script>
          <script async src="https://static.addtoany.com/menu/page.js"></script>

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
     </footer>
     <!-- footer ends here -->
 </body>
 </html>