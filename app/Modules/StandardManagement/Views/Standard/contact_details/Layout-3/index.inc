 <?php include("../ezycrd-files/includes/config.php"); ?>
 <!doctype html>
 <html>
 <head>
      <title>{{NAME}} - {{DESIGNATION}}</title>
      <meta name="title" content="{{NAME}} - {{DESIGNATION}}" />
      <meta name="description" content="" />
      <?php include(S_INCLUDESPATH . "head.php"); ?>

     <style>
        @import url("https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&family=Montaga&display=swap");:root{--primary:{{MAIN_COLOR}};--secondary:{{SECOND_COLOR}};--light:#ff3b43;--dark:#212529;--black:#000000;--background:#2e2661;--white:#ffffff}body{font-family:"Montaga",serif;font-size:15px;line-height:160%;letter-spacing:0;background:url(../ezycrd-files/images/counterbg.png)center center no-repeat;background-attachment:fixed;background-size:cover;box-sizing:border-box;margin:auto;display:block}#business-card{max-width:400px;padding:10px 10px 0 10px;margin:auto;display:block}.main-card-sec{position:relative;background:var(--primary);padding:20px 0;margin-top:20px;overflow:hidden;border-radius:15px}
     </style>
 </head>
 <body>
     <article id="business-card">
         <!-- Contact Details section start -->
         <section class="main-card-sec p-0 m-0">
             <img src="../ezycrd-files/images/cd_layout_3/top-shape.svg" alt="top shape" class="logo-shape">
             <div class="container" id="contact-sec">
                 <div class="row align-items-center">
                     <div class="col-12" id="profile-photo">
                         <div class="col-12 mt-2">
                             <img src="<?= S_IMGPATH ?>{{LOGO}}" alt="logo image" class="logo-image img-fluid w-50">
                         </div>
                         <div class="col-12">
                             <img src="<?= S_IMGPATH ?>{{PROFILE}}" alt="profile" class="profile-photo-image img-fluid">
                         </div>
                         <div class="col-12 my-2 pt-1">
                             <div id="content-box-sec">
                                 <h1 class="mb-0 profile-name text-center">{{NAME}}
                                     <span class="designation">
                                         <p class="my-1 text-center">{{DESIGNATION}}</p>
                                     </span>
                                 </h1>
                             </div>
                         </div>
                     </div>
                     <div class="col-12 p-0">
                         <div class="contact-details-sec">
                             <div class="contact-details-with-icon">
                                 <div class="icon"><a href="tel:{{PHONE}}"><img src="../ezycrd-files/images/cd_layout_3/call.svg" alt="call"></a></div>
                                 <div class="content"> <a href="tel:{{PHONE}}">{{PHONE}}</a> </div>
                             </div>
                             <div class=" contact-details-with-icon">
                                 <div class="icon"><a href="mailto:{{EMAIL}}"><img src="../ezycrd-files/images/cd_layout_3/email.svg" alt="email"></a>
                                 </div>
                                 <div class="content">
                                     <p class="ellipses"><a href="mailto:{{EMAIL}}">{{EMAIL}}</a></p>
                                 </div>
                             </div>
                             <div class="contact-details-with-icon">
                                 <div class="icon"><a href="{{MAP_LINK}}" target="_blank"><img src="../ezycrd-files/images/cd_layout_3/location-icon.svg" alt="address"></a></div>
                                 <div class="content address-content"> <a href="{{MAP_LINK}}" target="_blank">{{ADDRESS}}</a> </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section>
         <!-- Contact Details section end -->
         <style>
            img.logo-shape{width:113%;position:relative;left:-15px;right:9px;top:-6px}#contact-sec .logo-image{width:150px;height:auto;margin:auto auto 10px;display:block}@media (max-width:350px){#contact-sec .logo-image{width:150px}}#contact-sec #profile-photo{background-image:url(../ezycrd-files/images/profile-bg.svg)!important;background-position:top;background-repeat:no-repeat;background-size:100%}@media (min-width:400px){#contact-sec #profile-photo{padding-top:0}}#contact-sec .profile-photo-image{width:120px;height:120px;padding:0;border:3px solid var(--black);border-radius:50%;margin:auto;display:block}#contact-sec #content-box-sec .profile-name{font-family:Merriweather,serif;font-style:normal;font-weight:600;font-size:22px;line-height:20px;color:var(--secondary);margin-top:10px}#contact-sec .designation p{font-family:Montaga,serif;color:var(--black);font-style:normal;font-weight:400;font-size:15px;line-height:23px}.address-content{overflow:hidden;width:calc(100% - 4em)}.contact-details-sec{margin:20px 0;position:relative;z-index:10}.contact-details-sec .left-icon-bg{position:absolute;left:0;right:0;background:var(--background);width:50px;height:100%;z-index:1}.contact-details-sec .contact-details-with-icon{align-items:center;color:rgba(34,32,32,.8705882353);margin-bottom:10px;margin-left:10px;overflow:hidden;position:relative;z-index:10}.contact-details-sec .contact-details-with-icon .icon{width:30px;height:30px;display:flex;align-items:center;float:left;margin-right:15px;background:var(--black);border-radius:50px}.contact-details-sec .contact-details-with-icon .icon img{width:20px}.contact-details-sec .contact-details-with-icon .icon .phone{width:15px}.contact-details-sec .contact-details-with-icon .icon a{margin:auto;display:block}.contact-details-sec .contact-details-with-icon .content a{color:rgba(34,32,32,.8705882353);font-size:15px;text-decoration:none;margin-bottom:0;font-weight:400;line-height:150%}@media (max-width:400px){#contact-sec .profile-photo-image{width:110px;height:110px}#contact-sec #content-box-sec .profile-name{font-size:18px;font-weight:700}.contact-details-sec .contact-details-with-icon .content a{font-size:15px}}.contact-details-sec .contact-details-with-icon .content .ellipses{overflow:hidden;white-space:nowrap;text-overflow:ellipsis;width:calc(100% - 5em);margin-bottom:0}
         </style>
         <!-- Connect Now section start -->
         <section class="pt-0" id="connect-sec">
             <div class="container pt-2" id="connect-links">
                 <div class="title-box">
                     <img src="../ezycrd-files/images/cd_layout_3/logo-shape-design.svg" alt=" money matters" class="about-logo">
                     <h2 class="text-center about-title">Connect Now</h2>
                 </div>
                 <div class="p-0 position-relative" id="connect-links">
                     <ul>
                         <li><a href="{{VCFNAME}}.vcf" download><img class="img-fluid rounded-circle me-3 ms-4" src="../ezycrd-files/images/cd_layout_3/cta.svg" alt="Add To Contact">Add toPhoneBook</a></li>
                         <li><a href="whatsapp.php" target="_blank"><img src="../ezycrd-files/images/cd_layout_3/whatsapp-w.svg" alt="whatsapp" title="whatsapp" class="me-3 ms-4"><span> Whatsapp Chat</span></a></li>
                         {{MAP_LINK_SECTION}}
                         {{WEBSITE_SECTION}}                  
                    </ul>
                 </div>
             </div>
         </section>
         <!-- Connect Now section ends -->
         <style>
           img.about-logo{width:50px;margin:auto;display:block}#connect-sec{z-index:9999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--primary);padding:20px 0;margin-top:20px;overflow:hidden;border-radius:15px}#connect-sec a.btns{font-size:18px;margin:auto!important;display:block!important;line-height:21px;color:var(--black);text-decoration:none;text-align:center;font-weight:500}@media (min-width:400px){#connect-sec a.btns{font-size:15px}}#connect-sec #connect-links ul{text-align:center}@media (max-width:376px){#connect-sec #connect-links ul li{width:100%}}#connect-sec #connect-links ul li a{text-decoration:none;color:var(--black)!important;display:block;text-align:left}#connect-sec #connect-links ul li a img{display:inline-block;width:auto;height:21px;font-size:15px}#connect-sec #connect-links ul li a img.share-img{border:none}#connect-sec #connect-links ul li a span{display:inline-block}#connect-sec #connect-links ul li a.addtocontactbtns{display:inline-block;color:var(--white);font-size:15px;width:100%!important;font-family:Merriweather,serif;font-weight:500}#connect-sec #connect-links ul li a.addtocontactbtns:hover{background:0 0}#connect-sec #connect-links ul li{color:var(--light);border:1px solid var(--light);display:inline-block;padding:10px;margin:10px 0;border-radius:30px;color:var(--light);list-style:none;width:100%;background:0 0;border:1px solid var(--light)}#connect-sec #connect-links ul li:last-child{width:100%;align-items:left}ol,ul{list-style:none;padding:0;margin:0}
         </style>

         <!-- About us section start -->
         <?php include(S_INCLUDESPATH . "au.php"); ?>

        <!-- About us section end -->

         <!-- Product-services section start -->
         <?php include(S_INCLUDESPATH . "ps.php"); ?>

      <!-- Product-services section end -->

         <!-- Downloads section Starts here -->
           <section class="p-0 pb-2 mb-4" id="download-sec">
             <h2 class="text-center d-block mx-auto my-2 mb-3">Downloads</h2>
              {{DOWNLOAD_LINKS}}      
           </section>
         <!-- Downloads  section ends here -->
         <style>
            section#download-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--primary)!important;color:var(--primary)!important;font-size:18px;font-style:normal;font-weight:600;line-height:25px;margin-top:20px;overflow:hidden;border-radius:15px}h2{color:var(--dark);text-align:center;font-family:Merriweather,serif;line-height:150%;margin-bottom:0;font-weight:700;font-size:24px}.download-brochure{margin-left: 13px; background-color:var(--light);border:none;color:var(--white);padding:8px 20px;cursor:pointer;font-size:16px;width:353px;border-radius:10px}a{text-decoration:none}
         </style>

         <!-- Social media links section starts here -->
           <section class="mb-3">
             <section class="pt-0 pb-0" id="social-link">
                 <div class="social-link-box-sec">
                     <div class="box">
                         <div class="social-link">
                          {{SOCIAL_MEDIA_SECTION}}
                         </div>
                     </div>
                 </div>
             </section>
         </section>
       
         <!-- Social media links section ends here -->
         <style>
           #social-link{padding:12px 0;position:relative;background:var(--primary);margin-top:20px;overflow:hidden;border-radius:15px}.social-link{display:flex;align-items:center;position:relative;z-index:999}.social-link div{width:35px;height:35px;margin:15px auto;display:block;border-radius:50px;display:flex;align-items:center}.social-link img{width:50px!important;position:relative;z-index:10;border-radius:50%;box-shadow:0 4px 4px 0 rgba(0,0,0,.25)}.social-link-box-sec{width:90%;padding:10px;margin:0 auto;font-size:15px!important}
         </style>
         <!-- By ezycrd section links  starts here -->
         <section class="p-0 mb-5 text-right" id="ezycrd-link">
             <a href="https://www.ezycrd.com/" class="transprent-btns text-dark mb-4" target="_blank"><small>By <span>ezycrd.com</span></small> </a>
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
                 <div class="main-card-sec">
                     <ul class="nav nav-pills">
                         <li class="nav-item">
                             <a class="nav-link d-flex" href="{{VCFNAME}}.vcf" download> <img src="../ezycrd-files/images/cd_layout_3/user-circle-plus-icon.svg" class="me-2" alt="Save Contact" title="Save Contact"> Add to phonebook</a>
                         </li>
                         <li class="nav-item">
                             <a class="nav-link d-flex" href="whatsapp.php" target="_blank"> <img src="../ezycrd-files/images/cd_layout_3/whatsapp-icon.svg" class="me-2" alt="WhatsApp Chat" title="WhatsApp Chat"><span>Chat<span></a>
                         </li>
                     </ul>
                 </div>
             </article>
         </div>
         <!-- footer-box section ends here -->
         <style>
            .footer-box-sec{background-color:var(--primary);width:100%;position:fixed;bottom:0;z-index:9999;margin-top:10px}.footer-box-sec #business-card{padding:0;position:relative;margin-bottom:0}.footer-box-sec #business-card .main-card-sec{overflow:hidden!important}.footer-box-sec .main-card-sec{position:relative;background:var(--primary)!important;padding:0;margin-top:0;overflow:hidden}@media(min-width:600px){.footer-box-sec #business-card{max-width:600px!important;overflow:hidden}}@media(min-width:331px)and(max-width:400px){.footer-box-sec .main-card-sec .nav{margin:0 10px}}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:scroll;overflow-y:hidden}.footer-box-sec .main-card-sec .nav{display:flex;align-items:end;margin:0 auto!important;max-width:400px;justify-content:center}@media(min-width:600px){.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:hidden;overflow-y:hidden}}.footer-box-sec .main-card-sec .nav li a{color:var(--dark)!important;font-size:13px;width:-moz-max-content;width:fit-content;font-weight:400;padding:.5rem 15px;margin:10px 6px;background:var(--white)}.footer-box-sec .main-card-sec .nav li a img{margin:auto;height:auto;width:22px;-o-object-fit:contain;object-fit:contain}
         </style>
         <!-- share section starts here -->
         <div class="share">
             <div class="share__header">
                 <div class="plus"><img src="../ezycrd-files/images/cd_layout_3/share.svg" alt="" /></div>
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
            .share{max-width:45px;width:100%;overflow:hidden;position:fixed;bottom:15%;right:4%;background:var(--white);border-radius:20px;box-shadow:0 0 16px 7px rgba(0,0,0,.1);transition:all .3s ease;height:47px;z-index:999999!important}.share .share__header{padding:10px;display:flex;justify-content:space-between;align-items:center}.share .share__header .plus{display:inline-block;padding:0;border-radius:50%;width:25px;height:25px;text-align:center;cursor:pointer}.share .share__content{padding:0 5px}.share .share__content .item{opacity:1;display:flex;align-items:center;margin:15px 0;transform:translateX(-150%)}.share .share__content .item.reveal{transition-delay:.5s;transition:transform .3s ease;transform:translateX(0)}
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