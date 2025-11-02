<?php include("../ezycrd-files/includes/config.php"); ?>
<!doctype html>
<html>
<head>
    <title>Testing - Web Developer</title>
    <meta name="title" content="Testing - Web Developer" />
    <meta name="description" content="" />
    <?php include(S_INCLUDESPATH . "head.php"); ?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Anton&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');:root{--primary:;--secondary:;--light:#F7F7F7;--dark:#000;--white:#fff;--background:#333}body{font-family:"Montserrat",sans-serif;font-size:15px;line-height:160%;color:var(--dark);background:var(--background);background-size:cover;background-attachment:fixed;box-sizing:border-box;margin:auto;display:block;position:relative}body::before{position:absolute;top:0;left:0;height:100%;content:"";width:100%}#business-card{max-width:400px;padding:10px 10px 0 10px;margin:auto;display:block;position:relative;margin-bottom:30px}.main-card-sec{position:relative;margin-top:15px;overflow:hidden}
    </style>
</head>

<body>
    <article id="business-card" class="mb-2">
        <!-- Contact details section starts -->
        <section class="pt-0 pb-3 m-0" id="contact-sec">
            <div class="main-content-box mt-3">
                <div class="container">
                    <img src="<?= S_IMGPATH ?>" alt="Logo" class="img-fluid mx-auto d-block my-4 w-50">
                    <div class="profile-img"><img src="<?= S_IMGPATH ?>" alt="Profile" class="img-fluid profile-photo">
                    </div>
                    <h1 class="text-center text-black">Testing</h1>
                    <p class="subtitle text-center text-black mb-0 opacity-75">Web Developer</p>
                </div>
                <div class="profile-divider"></div>
                <div class="contact-details-sec pt-5 primary-background">
                    <div class="container position-relative py-4">
                        <div class="contact-details-with-icon">
                            <div class="icon phone"><a href="tel:1345165782"><img src="../ezycrd-files/images/cd_layout_2/call.svg" alt="Cell Number"></a></div>
                            <div class="content"><a href="tel:1345165782" class="text-black">1345165782</a></div>
                        </div>
                        <div class="contact-details-with-icon my-4">
                            <div class="icon email"><a href="mailto:info@example.com"><img src="../ezycrd-files/images/cd_layout_2/email.svg" alt="Email"></a></div>
                            <div class="content"><a href="mailto:info@example.com" class="text-black">kirti.keswani2001@gmail.com</a></div>
                        </div>
                        <div class="contact-details-with-icon">
                            <div class="icon address"><a href="https://maps.app.goo.gl/" target="_blank"><img src="../ezycrd-files/images/cd_layout_2/direction-icon.svg" alt="Location"></a></div>
                            <div class="content address-content"><a href="https://maps.app.goo.gl/" class="text-black" target="_blank">flat no 7 , jai mata di society opp seva kunj panchavati, nashik</a></div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- Contact details section ends -->
        <style>
            #contact-sec{position:relative;background:var(--light);border:5px solid var(--primary)}#contact-sec .contact-details-sec{background-color:var(--light);margin-top:-46px}#contact-sec h2{font-family:"Anton",sans-serif!important;font-size:24px}#contact-sec h2 span{color:var(--primary)!important}#contact-sec .contact-details-sec .container{position:relative;z-index:999}#contact-sec .contact-details-sec .contact-details-with-icon{color:var(--dark);display:block;margin-bottom:10px;margin-left:5px;padding-right:15px;overflow:hidden;position:relative}#contact-sec .contact-details-sec .contact-details-with-icon .icon{display:flex;align-items:center;float:left;margin-right:5px;border-radius:50px}#contact-sec .contact-details-sec .contact-details-with-icon .icon img{margin:auto;display:block}#contact-sec .contact-details-sec .contact-details-with-icon .icon a{margin:auto;display:block;margin-right:10px}#contact-sec .contact-details-sec .contact-details-with-icon .content{margin-left:40px}#contact-sec .contact-details-sec .contact-details-with-icon .content a{color:var(--dark);text-decoration:none;word-break:break-word;font-weight:400;margin-bottom:0;line-height:160%}@media(min-width:568px){#contact-sec .contact-details-sec .contact-details-with-icon .content a{font-size:15px}}.main-content-box{position:relative;margin-top:50px}.profile-photo{max-width:118px;border:3px solid var(--primary);border-radius:50%}.profile-photo{width:140px;background:var(--secondary);margin-top:-50px;border-radius:50%}.profile-img{margin-top:17%;margin-left:32%}p.subtitle{font-style:normal;text-align:left;line-height:150%;letter-spacing:0.05em;position:relative;font-weight:400;font-size:14px;color:rgba(21,21,21,0.8901960784)}h1{font-size:15px;font-style:normal;font-weight:700;line-height:25px;margin:0;text-align:left;z-index:999;position:relative;margin-top:10px;text-transform:uppercase;letter-spacing:0px!important}.profile-divider{background:var(--white);height:8px;width:100%}.content.address-content{overflow:hidden}
        </style>

        <!-- Connect Now section starts -->
        <section class="pb-3 mb-0 bg-white" id="connect-sec">
            <h3 class="text-center d-block mx-auto my-2">Connect Now</h3>
            <div class="p-0 position-relative" id="connect-links">
                <ul>
                    <li><a href="testing.vcf" download><img class="img-fluid rounded-circle me-2" src="../ezycrd-files/images/cd_layout_2/user-circle-plus-icon.svg" alt="Add To Contact">Add to PhoneBook</a></li>
                    <li><a href="whatsapp.php" target="_blank"><img src="../ezycrd-files/images/cd_layout_2/whatsapp-icon.svg" alt="whatsapp" title="whatsapp" class="me-2"><span>Whatsapp Chat</span></a></li>
                    <li><a href="https://maps.app.goo.gl/" target="_blank"><img src="../ezycrd-files/images/cd_layout_2/map-location-icon.svg" alt="Direction" title="Direction" class="me-2"><span>View Location</span></a></li>
                    
                 <li><a href="https://www.abc.com" target="_blank">
                    <img class="img-fluid rounded-circle me-3 ms-4" src="../ezycrd-files/images/cd_layout_2/globe.svg" alt="Website">Website Link</a>
                </li>
                          
                    </ul>
            </div>
        </section>
        <!-- Connect Now section ends -->
        <style>
            section#connect-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--light);margin-top:15px;overflow:hidden}section#connect-sec h3{color:var(--primary)!important;font-family:"Anton",sans-serif!important;font-size:26px;font-style:normal}section#connect-sec #connect-links{position:relative;background:var(--light);padding:20px 0 10px;right:0;width:100%}section#connect-sec #connect-links ul li{display:block;padding:8px 10px 8px 36px;margin:5px;border:1px solid var(--primary);border-radius:5px;color:var(--white);list-style:none;width:100%;margin:10px 0}@media(max-width:358px){section#connect-sec #connect-links ul li{width:100%}}section#connect-sec #connect-links ul li a img{display:block;display:inline-block;width:auto;height:21px;font-size:15px;border-radius:50%;box-shadow:0px 4px 4px 0px rgba(0,0,0,0.25)}section#connect-sec #connect-links ul li:last-child{width:100%}section#connect-sec #connect-links ul li a{text-decoration:none;color:var(--dark);font-weight:500}ol,ul{list-style:none;padding:0;margin:0}
        </style>

        <!-- About us section starts -->
        <?php include(S_INCLUDESPATH . "au.php"); ?>

        <!-- About us section ends -->

        <!-- Product-services section starts -->
        <?php include(S_INCLUDESPATH . "ps.php"); ?>

        <!-- Product-services section end -->

        <!-- Downloads section Starts here -->
        <section class="pb-3 mb-0" id="download-sec">
            <h3 class="text-center d-block mx-auto my-2 mb-3">Downloads</h3>
             <button class="btn mb-2 d-flex align-items-start download-brochure"><a href="http://localhost/ezycrd-tool/StandardCard" download target="_blank" class="d-flex align-items-center"><i class="fa fa-download"></i> Brochure</a></button>
        </section>
        <!-- Downloads  section ends here -->
        <style>
            section#download-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--light);margin-top:15px;overflow:hidden}section#download-sec h3{color:var(--primary)!important;font-size:26px;font-style:normal}.btn{background-color:var(--primary);border:none;color:var(--white);padding:12px 30px;cursor:pointer;font-size:20px;width:100%;border-radius:10px}.btn a{color:var(--white)}.btn:hover{background-color:var(--secondary)}
        </style>

        <!-- Social media links section starts here -->
         <section class="main-card-sec mb-3 bg-white" id="social-link">
            <div class="container">
                <div class="social-link-sec">
                  
                        <div>
                            <a href="https://www.facebook.com" target="_blank">
                            <img src="../ezycrd-files/images/cd_layout_2/facebook-icon.svg" class="img-fluid" alt="Facebook">
                            </a>
                        </div>
                        <div>
                            <a href="https://www.instagram.com" target="_blank">
                            <img src="../ezycrd-files/images/cd_layout_2/instagram-icon.svg" class="img-fluid" alt="Instagram">
                            </a>
                        </div>
                        <div>
                            <a href="https://www.facebook.com" target="_blank">
                            <img src="../ezycrd-files/images/cd_layout_2/linkedin-icon.svg" class="img-fluid" alt="LinkedIn">
                            </a>
                        </div>
                         <div>
                            <a href="https://www.youtube.com" target="_blank">
                            <img src="../ezycrd-files/images/cd_layout_2/youtube-icon.svg" class="img-fluid" alt="youtube">
                            </a>
                        </div>
    
                </div>
            </div>
        </section>
       
        <!-- Social media links section ends here -->
        <style>
            #social-link{padding:12px 0;background:var(--light)}.social-link-sec{display:flex;align-items:center;position:relative;z-index:999}.social-link-sec div{margin-top:10px;width:70px;height:70px;margin:15px auto;display:block;border-radius:50px;display:flex;align-items:center}.social-link-sec a{color:var(--dark);margin:auto;display:block}.social-link-sec img{width:45px!important;position:relative;z-index:10;border-radius:50%;box-shadow:0px 4px 4px 0px rgba(0,0,0,0.25)}
        </style>
        <!-- ezycrd links section starts here -->
        <section class="p-0 mb-5 text-right" id="ezycrd-link">
            <a href="https://www.ezycrd.com/" class="transprent-btns text-black mb-4" target="_blank"><small>By <span>ezycrd.com</span></small> </a>
        </section>
        <!-- ezycrd section links ends here -->
        <style>
          #ezycrd-link{width:100%;display:flex;align-items:center;justify-content:end}a{text-decoration:none}#ezycrd-link .transprent-btns{padding:3px 20px;font-size:12px;font-weight:500;background:0 0;border:0;color:var(--dark)!important;outline:0;transition:ease-in-out}
        </style>
    </article>

    <footer>
        <!--footer starts here-->
        <div class="footer-box-sec">
            <article id="business-card">
                <div class="main-card-sec bg-transparent">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link" href="jayshree-veeramana.vcf" download> <img src="../ezycrd-files/images/cd_layout_2/user-circle-plus-icon.svg" class="me-2" alt="Save Contact" title="Save Contact"> Add to Phonebook</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="whatsapp.php" target="_blank"> <img src="../ezycrd-files/images/cd_layout_2/whatsapp-icon.svg" class="me-2" alt="WhatsApp Chat" title="WhatsApp Chat"><span>Chat<span></a>
                        </li>
                    </ul>
                </div>
            </article>
        </div>
        <style>
            .footer-box-sec{background-color:var(--primary);width:100%;position:fixed;bottom:0;z-index:9999;margin-top:10px}.footer-box-sec #business-card{padding:0;position:relative;margin-bottom:0}.footer-box-sec #business-card .main-card-sec{overflow:hidden!important}.footer-box-sec .main-card-sec{position:relative;background:var(--primary)!important;padding:0;margin-top:0;overflow:hidden}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:scroll;overflow-y:hidden}.footer-box-sec .main-card-sec .nav{display:flex;align-items:end;margin:0 auto!important;max-width:400px;justify-content:center}.footer-box-sec .main-card-sec .nav li a{color:var(--dark)!important;font-size:13px;width:-moz-max-content;width:fit-content;font-weight:400;padding:.5rem 15px;margin:10px 6px;background:var(--white)}.footer-box-sec .main-card-sec .nav li a img{margin:auto;height:auto;width:22px;-o-object-fit:contain;object-fit:contain}@media (min-width:600px){.footer-box-sec #business-card{max-width:600px!important;overflow:hidden}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:hidden;overflow-y:hidden}}@media (min-width:331px) and (max-width:400px){.footer-box-sec .main-card-sec .nav{margin:0 10px}}
        </style>
        <div class="share">
            <div class="share__header">
                <div class="plus"><img src="../ezycrd-files/images/cd_layout_2/share.svg" alt="" /></div>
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
        <style>
            .share{max-width:45px;width:100%;overflow:hidden;position:fixed;bottom:15%;right:4%;background:var(--white);border-radius:20px;box-shadow:0 0 16px 7px rgba(0,0,0,0.1);transition:all .3s ease;height:47px;z-index:999}.share .share__header{padding:10px 10px;display:flex;justify-content:space-between;align-items:center}.share .share__header .plus{display:inline-block;padding:0;border-radius:50%;width:25px;height:25px;text-align:center;cursor:pointer}.share .share__content{padding:0 5px}.share .share__content .item{opacity:1;display:flex;align-items:center;margin:15px 0;transform:translateX(-150%)}.share .share__content .item.reveal{transition-delay:.5s;transition:transform .3s ease;transform:translateX(0)}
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