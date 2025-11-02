<?php include("../ezycrd-files/includes/config.php"); ?>
<!doctype html>
<html>
<head>
    <title>{{NAME}} - {{DESIGNATION}}</title>
    <meta name="title" content="{{NAME}} - {{DESIGNATION}}" />
    <meta name="description" content="" />
    <?php include(S_INCLUDESPATH . "head.php"); ?>
  <style>
 @import url(https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat+Alternates:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap);:root{--primary:{{MAIN_COLOR}};}.body-background-overlay{background-color:rgba(255,255,255,.6784313725);opacity:.9;transition:.3s,border-radius .3s,opacity .3s;height:100vh;width:100%;top:0;left:0;position:fixed}#business-card{max-width:400px;padding:10px 10px 50px;margin:auto;display:block;position:relative}.button,a,button{transition:.3s}.button:focus,a:focus,button:focus{text-decoration:none;outline:0}a:focus,a:hover{text-decoration:none}a,button{outline:0}ol,ul{list-style:none;padding:0;margin:0}.img-rounded{border-radius:40px}.main-card-sec{color:var(--white);position:relative;background-color:var(--white);padding:20px 0;margin-top:20px;overflow:hidden;z-index:999}.text-justify{text-align:start}
  </style>
</head>

<body>
  <article id="business-card">
    <!-- contact details section starts -->
    <section class="main-card-sec pt-0 m-0" id="contact-sec">
      <img src="<?= S_IMGPATH ?>{{LOGO}}" alt="logo" class="logo w-50">
      <img src="../ezycrd-files/images/cd_layout_8/back-img-profile.svg" alt="top curve shape" title="top curve shape" class="back-img-profile img-fluid">
      <img src="<?= S_IMGPATH ?>{{PROFILE}}" alt="Your Name" title="profile" class="profile">
      <h1>Your Name</h1>
      <p class="text-white text-center">{{DESIGNATION}}</p>
      <div class="container">
        <div class="contact-sec p-0">
          <div class="contact-box">
            <div class="icon">
              <a href="tel:{{PHONE}}"><img src="../ezycrd-files/images/cd_layout_8/call.svg" alt=""></a>
            </div>
            <div class="content">
              <a href="tel:{{PHONE}}">{{PHONE}}</a>
            </div>
          </div>
          <div class="contact-box">
            <div class="icon">
              <a href="mailto:{{EMAIL}}"><img src="../ezycrd-files/images/cd_layout_8/email.svg" alt=""></a>
            </div>
            <div class="content">
              <script type="text/javascript" async>
                var user = "info";
                var domain = "example.com";
                document.write('<a href="mailto:' + user + '@' + domain + '" class="email-link">');
                document.write(user + '@' + domain + '</a>');
              </script>
            </div>
          </div>
          <div class="address">
            <div class="icon">
                <a href="{{MAP_LINK}}" target="_blank">
                <img src="../ezycrd-files/images/cd_layout_8/location.svg" alt="Location">
                </a>
            </div>
            <div class="content">
                <a href="{{MAP_LINK}}" target="_blank">
                     <p>{{ADDRESS}}</p>
               </a>
            </div>
          </div>
        </div>
    </section>
    <style>
    #contact-sec a.cta,h1{font-family:Rokkitt,serif}#contact-sec .username-image-sec h1,h1{margin-bottom:0}#contact-sec .username-image-sec{display:flex;align-items:center;justify-content:flex-start;padding-top:140px;margin-top:5%}#contact-sec .username-image-sec .designation{margin:0;padding-left:5px;left:0;bottom:0}@media (max-width:360px) and (min-width:340px){#contact-sec .username-image-sec{padding-top:140px;margin-top:10%}}@media (min-width:360px){#contact-sec .username-image-sec{padding-top:150px;margin-top:12%}}#contact-sec{background:var(--primary)}#contact-sec .ctr-line{width:50px;height:130px;background:#ec8944;margin:auto;left:0;right:0;top:0;position:absolute}#contact-sec .contact-sec{padding:10px 0;display:flex;justify-content:space-between;flex-wrap:wrap;margin:auto;position:relative;z-index:99}#contact-sec .contact-sec .contact-box{display:flex;align-items:center;margin:5px 0;width:100%}#contact-sec .contact-sec .contact-box .icon{margin-right:10px;border-radius:50%;background:#fff;width:32px;height:32px;text-align:center}#contact-sec .contact-sec .contact-box .content a{color:#fff;text-decoration:none}#contact-sec .contact-sec .address{background:0 0;display:flex;align-items:start;margin:5px 0}#contact-sec .contact-sec .address p{color:var(--white);font-size:14px;font-weight:400;text-align:start;margin:0;letter-spacing:0}#contact-sec .contact-sec .address .icon{margin-right:10px;border-radius:50%;background:#fff;padding:1px 4px}#contact-sec .contact-sec .address .icon img{width:25px;padding:0}#contact-sec .btn-sec{display:flex;justify-content:space-around;flex-wrap:wrap;position:relative;z-index:999}#contact-sec a.cta{background:#eff3f6;color:var(--black);border:0;padding:10px;word-break:break-all;font-size:18px;width:-moz-fit-content;min-width:-moz-fit-content;min-width:fit-content;text-decoration:none;font-weight:700;border-radius:30px;letter-spacing:0;margin:5px auto;box-shadow:2px 3px 10px rgba(97,101,179,.2)}#contact-sec a.cta img{margin-right:5px;width:20px}.back-img-profile{position:absolute;right:-90px;top:53%;transform:translateY(-52%);z-index:0}#contact-sec img.profile{margin:0 auto auto;display:block;position:relative;width:150px}#contact-sec .top-shape.img-fluid{width:100%;position:relative;margin-top:-190px;margin-bottom:20px}@media (max-width:376px){#contact-sec .top-shape.img-fluid{margin-top:-140px}}img.logo{position:relative;display:block;z-index:99;margin:0 auto 25px;background:#fff;padding:15px 35px;border-radius:0 0 30px 30px}h1{color:var(--white);text-align:center;margin-top:10px;line-height:150%;font-size:32px;z-index:99;position:relative}.content.address-content{overflow:hidden}
    </style>
    <!-- contact details section ends -->

    <!-- Connect Now section start-->
    <section class="main-card-sec pb-3 mb-0" id="connect-sec">
      <h2 class="col-12  mx-auto my-2 text-center">
        <span>Connect Now</span>
      </h2>
      <div class="main-card-sec p-0 position-relative" id="connect-links">
        <ul>
          <li><a href="{{VCFNAME}}.vcf" download><img class="img-fluid rounded-circle me-2" src="../ezycrd-files/images/cd_layout_8/user-circle-plus-icon.svg" alt="Add To PhoneBook">Add to PhoneBook</a></li>
          <li><a href="whatsapp.php" target="_blank"><img src="../ezycrd-files/images/cd_layout_8/whatsapp-icon.svg" alt="whatsapp" title="whatsapp" class="me-2"><span>Start Whatsapp Chat</span></a></li>
           {{MAP_LINK_SECTION}}
            {{WEBSITE_SECTION}} 
        </ul>
      </div>
    </section>
    <style>
     #connect-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:#fafafa}#connect-sec h3{font-family:"Montserrat Alternates",sans-serif;color:#ee4824!important;font-size:18px;font-style:normal;font-weight:600;line-height:25px}#connect-sec h2{color:var(--primary)!important}#connect-sec #connect-links{position:relative;background:#fafafa;padding:20px 0 10px;right:0;width:100%}#connect-sec #connect-links ul li{display:block;padding:8px 10px 8px 36px;margin:10px 0;border:1px solid var(--primary);border-radius:5px;color:#fff;list-style:none;width:100%}@media (max-width:358px){#connect-sec #connect-links ul li{width:100%}}#connect-sec #connect-links ul li a img{display:inline-block;width:auto;height:21px;border-radius:50%;box-shadow:0 4px 4px 0 rgba(0,0,0,.25)}#connect-sec #connect-links ul li a span{display:inline-block;color:var(--black);font-weight:500}#connect-sec #connect-links ul li:last-child{width:100%}#connect-sec #connect-links ul li a{text-decoration:none;color:var(--black);font-weight:500}
    </style>
    <!-- Connect Now section end-->

    <!-- About us section start-->

    <?php include(S_INCLUDESPATH . "au.php"); ?>

    <!-- About us section end-->

    <!--Product services section start-->

    <?php include(S_INCLUDESPATH . "ps.php"); ?>

    <!--Product services section end-->

     <!-- Downloads section Starts here -->
  
          <section class="main-card-sec p-0 pb-2 mb-4" id="download-sec">
          <h2 class="text-center d-block mx-auto my-2 mb-3">Downloads</h3>
             {{DOWNLOAD_LINKS}}
         </section>
         <!-- Downloads  section ends here -->
<style>section#download-sec{padding:15px;z-index:999;-webkit-backdrop-filter:blur(50px);backdrop-filter:blur(50px);position:relative;background:var(--white)}section#download-sec h3{color:#000!important;font-size:18px;font-style:normal;font-weight:600;line-height:25px}.download-brochure{background-color:var(--primary);border:none;color:#fff;padding:8px 20px;cursor:pointer;font-size:16px;width:353px;border-radius:10px} </style>
    <!-- Social media links section starts here -->
     <section class="main-card-sec mb-3 " id="social-link">
      <div class="container ">
        <div class="social-link-sec">
           {{SOCIAL_MEDIA_SECTION}}
        </div>
      </div>
    </section>
   
  </article>
  <style>
  #social-link{padding:12px 0;background:var(--white)}.social-link-sec{display:flex;align-items:center;position:relative;z-index:999}.social-link-sec div{width:35px;height:35px;margin:15px auto;display:block;border-radius:50px;display:flex;align-items:center}.social-link-sec a{color:#070707;display:block}.social-link-sec img{width:50px!important;position:relative;z-index:10;border-radius:50%;box-shadow:0 4px 4px 0 rgba(0,0,0,.25)}
  </style>
  <!-- Social media links section ends here -->
  <!-- footer section starts-->
  <>
    <div class="footer-box-sec">
      <article id="business-card">
        <div class="main-card-sec bg-transparent">
          <ul class="nav nav-pills">
            <li class="nav-item">
              <a class="nav-link" href="{{VCFNAME}}.vcf" download> <img src="../ezycrd-files/images/cd_layout_8/user-circle-plus-icon.svg" class="me-2" alt="Save Contact" title="Save Contact">Add to PhoneBook</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="whatsapp.php" target="_blank"> <img src="../ezycrd-files/images/cd_layout_8/whatsapp-icon.svg" class="me-2" alt="WhatsApp Chat" title="WhatsApp Chat">Chat</a>
            </li>
          </ul>
        </div>
      </article>
    </div>
    <style>
      .footer-box-sec{background-color:var(--primary);width:100%;position:fixed;bottom:0;z-index:9999;margin-top:10px;overflow-x:hidden}.footer-box-sec #business-card{padding:0;position:relative;margin-bottom:0}.footer-box-sec .main-card-sec{position:relative;background-color:transparent;max-width:450px;padding:0;overflow:hidden;margin:auto}.footer-box-sec .main-card-sec .nav{display:flex;flex-wrap:nowrap;justify-content:space-between;margin:0 15px}@media (max-width:330px){.footer-box-sec .main-card-sec .nav{margin:0 4px}}@media (min-width:331px) and (max-width:400px){.footer-box-sec .main-card-sec .nav{margin:0 10px}}.footer-box-sec .main-card-sec .nav li a{color:#000!important;width:-moz-max-content;width:max-content;font-weight:400;padding:.5rem 16px;margin:10px 6px;background:#fff}.footer-box-sec .main-card-sec .nav li a img{margin:auto;height:auto;width:22px;-o-object-fit:contain;object-fit:contain}footer-box-sec .main-card-sec .nav{margin:0 10px;display:flex;align-items:end;justify-content:center}.footer-box-sec #business-card .main-card-sec{overflow:hidden!important}@media (min-width:600px){.footer-box-sec #business-card{max-width:600px!important;overflow:hidden}.footer-box-sec #business-card .main-card-sec .nav{margin:0 10px;display:flex;align-items:center}.footer-box-sec .nav{flex-wrap:nowrap!important;overflow-x:hidden;overflow-y:hidden}}@media (max-width:400px){.footer-box-sec .nav{overflow-x:scroll!important;overflow-y:hidden}}
    </style>
    <div class="share">
        <div class="share__header">
          <div class="plus"><img src="../ezycrd-files/images/cd_layout_8/share.svg" alt="" /></div>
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
    <!--AddToAny script-->
    <script>
    var a2a_config = a2a_config || {};
    a2a_config.onclick = 1;
    </script>
    <script async src="https://static.addtoany.com/menu/page.js"></script>
    <!-- AddToAny END -->
    <style>
      .share {
        max-width: 45px;
        width: 100%;
        overflow: hidden;
        position: fixed;
        bottom: 15%;
        right: 4%;
        background: #f9f9f9;
        border-radius: 20px;
        box-shadow: 0px 0px 16px 7px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 47px;
        z-index: 999;
      }

      .share .share__header {
        padding: 10px 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .share .share__header.active {
        background: #e6e6e6;
        border-top-left-radius: 5px;
        border-top-right-radius: 5px;
      }

      .share .share__header span {
        color: #2196f3;
        letter-spacing: 1px;
      }

      .share .share__header .plus {
        display: inline-block;
        padding: 0px;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        text-align: center;
        cursor: pointer;
      }

      .share .share__header .plus span.v-cross {
        display: block;
        width: 2px;
        height: 13px;
        background: #fff;
        margin: 0 auto;
      }

      .share .share__header .plus span.h-cross {
        display: block;
        width: 13px;
        height: 2px;
        background: #fff;
        margin: -50% auto;
      }

      .share .share__header .plus.rotate {
        transform: rotate(45deg);
        transition: transform 0.3s cubic-bezier(0.87, -0.41, 0.19, 1.44);
      }

      .share .share__content {
        padding: 0px 5px;
      }

      .share .share__content .item {
        opacity: 1;
        display: flex;
        align-items: center;
        margin: 15px 0;
        transform: translateX(-150%);
      }

      .share .share__content .item.reveal {
        transition-delay: 0.5s;
        transition: transform 0.3s ease;
        transform: translateX(0);
      }

      .share .share__content .item img {
        width: 25px;
        height: 25px;
        margin-right: 10px;
      }

      .share .share__content .item p {
        color: #2196f3;
      }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/cde14cc095.js" crossorigin="anonymous"></script>
    <script src="<?=S_JSPATH?>main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.4.0/dist/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
</body>
</html>