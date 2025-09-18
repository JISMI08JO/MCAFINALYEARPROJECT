<!doctype html> 
 <html>

 <head>
   <title>Real Estate - Properties</title>
   <meta name="title" content="Credai - Nashik Metro - Member Name" />
   <meta name="description" content="Credai - Nashik Metro - Member Name" />
   <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
 </head>

 <body>
   <article id="business-card">
     <section class="main-card-sec pt-0 m-0" id="profile-sec">
       <!-- <div class="top-sec d-flex mt-2">
         <img src="<//?= RS_IMGPATH ?>credai-logo.svg" alt="Credai" title="Credai" class="c-logo mt-2 ms-4">
         <p class="ms-3 mb-2 fw-bold" style="font-size: small;">Confederation of Real Estate Developers' Associations of India, Nashik</p>
       </div> -->
       <div class="outer-container mt-4">
       <?php if (isset($logo) && $logo): ?>
        <img src="<?= RS_IMGPATH . $logo ?>" alt="Logo" class="l-logo">
    <?php endif; ?>
            <div class="text-container ps-2">
            <p class="txt fw-bold"><?= isset($org_name) ? $org_name : '' ?></p>
            <p class="txt"><?= isset($sector) ? $sector : '' ?></p>
            </div>
        </div>
       <div class="main-content-box mt-2">
         <div class="container">
         <?php if (isset($profile) && $profile): ?>
          <img src="<?= RS_IMGPATH . $profile ?>" class="img-fluid mx-auto d-block profile-photo mt-4">
      <?php endif; ?>
         <h1 class="name text-center fw-bold"><?= isset($name) ? $name : ''?></h1>
           <p class="subtitle text-center fst-italic fw-bold"><?= isset($designation) ? $designation : ''?></p>
         </div>
         <div class="profile-divider"></div>
         <div class="contact-details-sec pb-2 pt-4">
           <div class="container position-relative">
             <div id="icon-bg"></div>
             <!-- mobile number section -->
             <?php if (isset($phone) && $phone): ?>
              <div class="contact-details-with-icon d-flex align-items-center justify-content-start">
                  <div class="icon phone">
                      <a href="tel:+<?= $phone ?>">
                          <img src="<?= RS_IMGPATH ?>call-new.svg" class="p-1" alt="Cell Number">
                      </a>
                  </div>
                  <div class="content">
                  <a href="tel:+91<?= $phone ?>" target="_blank">+91&nbsp;<?= $phone ?></a>
                  </div>
              </div>
          <?php endif; ?>
          <!-- end -->
          <!-- Email section start -->
          <?php if (isset($email) && $email): ?>
          <div class="contact-details-with-icon d-flex align-items-center justify-content-start">
              <div class="icon email">
                  <a href="mailto:<?= $email ?>" target="_blank">
                      <img src="<?= RS_IMGPATH ?>email-new.svg" class="p-1" alt="Email">
                  </a>
              </div>
              <div class="content">
                  <a href="mailto:<?= $email ?>" target="_blank"><?= $email ?></a>
              </div>
            </div>
        <?php endif; ?>
           <!-- address section starts -->
          <?php if (isset($address) && $address): ?>
          <div class="contact-details-with-icon d-flex align-items-center justify-content-start">
              <div class="icon address">
                  <a href="<?=$location ?>" target="_blank">
                      <img src="<?= RS_IMGPATH ?>location-new.svg" class="p-1" alt="Location">
                  </a>
              </div>
              <div class="content address-content">
                  <a href="<?=$location ?>" target="_blank"><?= $address ?></a>
              </div>
          </div>
          <?php endif; ?>
         <!-- end -->
           </div>
         </div>
       </div>
     </section>
     <!-- profile section ends -->
     <!-- Connect Now section starts -->
     <section class="main-card-sec pb-3 mb-0" id="link-sec">
       <div class="text-center txt-title rounded-pill" id="cn-h2">
         <h2>
           <span> CONNECT </span> NOW
         </h2>
       </div>
       <div class="main-card-sec p-0 position-relative" id="other-links">
         <ul>
         <li><a href="<?= base_url('generate_vcf/'.(isset($name) ? $name : '')) ?>" download="<?= isset($name) ? $name : 'default_name' ?>"><img class="img-fluid rounded-circle me-2" src="<?= RS_IMGPATH ?>social-icons/user-circle-plus-icon.svg" alt="Add To Contact">Add to PhoneBook</a></li>
         <li><a href="<?= base_url('generate_whatsapp/'.(isset($name) ? $name : '')) ?>" target="_blank"><img src="<?= RS_IMGPATH ?>social-icons/whatsapp-icon.svg" alt="whatsApp" title="whatsapp" class="me-2"><span> WhatsApp Chat</span></a></li>
        <?php if (!empty($location)): ?><li><a href="<?= $location ?>" target="_blank"><img src="<?= RS_IMGPATH ?>social-icons/map-location-icon.svg" alt="Direction" title="Direction" class="me-2"><span>View Location</span></a></li><?php endif; ?>
        <?php if (!empty($website)): ?><li><a href="<?= $website ?>" target="_blank"><img class="img-fluid rounded-circle me-2" src="<?= RS_IMGPATH ?>social-icons/globe-icon.svg" alt="Website">Website Link</a></li><?php endif; ?>
         </ul>
       </div>
     </section>
     <!-- Connect Now section ends -->
   <!-- about us  card :- start -->
<?php if (
    isset($Description) && $Description ||
    isset($est_year) && $est_year ||
    isset($complete_projects) && $complete_projects ||
    isset($est_customers) && $est_customers ||
    isset($area_contructed) && $area_contructed
): ?>
<section class="main-card-sec pt-0" id="about-sec">
  <div class="text-center txt-title rounded-pill">
    <h2>
      <span> ABOUT </span> US
    </h2>
  </div>
  <?php if (isset($Description) && $Description): ?>
  <div class="container mt-4 mb-4">
      <p><?= $Description ?></p>
  </div>
  <?php endif; ?>
  <!-- About us section ends here -->

  <!-- four boxes section starts here -->
  <div class="counter-sec" id="about-us">
    <div class="row">
        <div class="col-6">
            <div class="box row">
            <?php if (isset($est_year) && $est_year): ?>
              <div class="col-12 p-0 my-2">
                  <div class="counters">
                    <p><span class="count fs-2 fw-bold"><?= $est_year ?></span></p>
                    <p class="mini-text">Established Year</p>
                  </div>
              </div>
              <?php endif; ?>
              <?php if (isset($complete_projects) && $complete_projects): ?>
                <div class="col-12 p-0 my-2">
                  <div class="counters">
                  <p><span class="count fs-2 fw-bold"><?= $complete_projects ?></span><span class="plus-sign">+</span></p>
                    <p class="mini-text">Completed Projects</p>
                    </div>
               </div>
               <?php endif; ?>
          </div>
        </div>
        <div class="col-6 border border-top-0 border-2 border-bottom-0 border-start-2 border-danger">
            <div class="box row">
            <?php if (isset($est_customers) && $est_customers): ?>
                <div class="col-12 p-0 my-2">
                  <div class="counters">
                    <p><span class="count fs-2 fw-bold"><?= $est_customers ?></span><span class="plus-sign">+</span></p>
                    <p class="mini-text ms-1">Esteemed Customers</p>
                  </div>
                </div>
                <?php endif; ?>
                <?php if (isset($area_contructed) && $area_contructed): ?>
                <div class="col-12 p-0 my-2">
                  <div class="counters">
                    <p><span class="count fs-2 fw-bold"><?= $area_contructed ?></span><span class="area-about">sq.ft.</span></p>
                    <p class="mini-text">Area Constructed</p>
                  </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
  </div>
</section>
<?php endif; ?>

 <!-- About us  section included here -->
 <?php if (isset($projects) && is_array($projects)) {
    $hasData = false;

    foreach ($projects as $project) {
        if (!empty($project['image']) || 
            !empty($project['Youtube_link']) || 
            !empty($project['pro_details_link']) || 
            !empty($project['pro_title']) || 
            !empty($project['pro_address']) || 
            !empty($project['pro_location']) || 
            !empty($project['pro_rerano']) || 
            !empty($project['type']) || 
            !empty($project['amount']) || 
            !empty($project['area']) || 
            !empty($project['amenities'])) {
            $hasData = true;
            break;
        }
    }

    if ($hasData): ?>
<section id="courses">
  <div class="main-card-sec" id="About-us">
    <div class="txt-title p-0 rounded-pill" id="about-sec">
      <h2 class="text-center mb-2">ONGOING PROJECTS</h2>
    </div>
    <div class="container">
      <div class="gallery-carousel owl-theme owl-carousel pnav-lftrgt">
        <?php foreach ($projects as $project): ?>
          <?php if (!empty($project['image']) || !empty($project['Youtube_link']) || !empty($project['pro_details_link']) || !empty($project['pro_title']) || !empty($project['pro_address']) || !empty($project['pro_location']) || !empty($project['pro_rerano']) || !empty($project['type']) || !empty($project['amount']) || !empty($project['area']) || !empty($project['amenities'])): ?>
            <div class="col-12 position-relative">
              <div class="video-position position-relative" id="about-sec">
                <img src="<?= RS_IMGPATH ?><?= $project['image'] ?>" alt="About Credai" class="img-fluid w-100">
                <div class="btn-flex">
                  <?php if (!empty($project['Youtube_link'])): ?>
                    <a href="<?= $project['Youtube_link'] ?>" target="_blank" class="ripple-block">
                      <i class="fa fa-play-circle" aria-hidden="true"></i>
                      <div class="ripple ripple-1"></div>
                      <div class="ripple ripple-2"></div>
                      <div class="ripple ripple-3"></div>
                    </a>
                  <?php endif; ?>
                </div>
              </div>
              <!-- view more section links  starts here -->
              <div class="main-more position-relative">
                <div class="more-details">
                  <a href="<?= $project['pro_details_link'] ?>" target="_blank"><small>view more details</small></a>
                </div>
              </div>
              <!-- view more section links ends here -->
              <div class="ongoing-text">
                <p class="mb-0 text-center"><span class="fw-bold" style="font-size: 19px;"><?= $project['pro_title'] ?></span></p>
                <?php if (!empty($project['pro_address'])): ?>
                  <span class="text" style="margin-left: 110px;"><?= $project['pro_address'] ?></span>
                <?php endif; ?>
                <?php if (!empty($project['pro_location'])): ?>
                  <a href="<?= $project['pro_location'] ?>" class="icon-link" target="_blank">
                    <img src="<?= RS_IMGPATH ?>ongoing-location.png" alt="Icon" class="direction-icon">
                  </a>
                <?php endif; ?>
                <p style="font-size: x-small;"><?= isset($project['pro_rerano']) ? $project['pro_rerano'] : '' ?></p>
              </div>
              <div class="boxes mt-3">
                <?php if (!empty($project['type']) || !empty($project['amount'])): ?>
                  <div class="text-box">
                    <?php if (!empty($project['type'])): ?>
                      <p><?= $project['type'] ?></p>
                    <?php endif; ?>
                    <?php if (!empty($project['amount'])): ?>
                      <p>Starting ₹<?= $project['amount'] ?></p>
                      <?php endif; ?>
                  </div>
                <?php endif; ?>
                <div class="divider"></div>
                <?php if (!empty($project['area']) || !empty($project['amenities'])): ?>
                  <div class="text-box">
                    <?php if (!empty($project['area'])): ?>
                      <p>Area&nbsp;<?= $project['area'] ?>&nbsp;sq.ft</p>
                    <?php endif; ?>
                    <?php if (!empty($project['amenities'])): ?>
                      <p>amenities&nbsp;<?= $project['amenities'] ?>+</p>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; } ?>
<!-- PS SECTION -->
<?php if (!empty($completed) && array_filter($completed, function($project) { 
    return !empty($project['comp_image']) || !empty($project['comp_title']) || !empty($project['comp_location']); 
})): ?>
<section id="courses">
  <div class="main-card-sec" id="About-us">
    <div class="txt-title p-0 rounded-pill" id="about-sec">
      <h2 class="text-center mb-2">COMPLETED PROJECTS</h2>
    </div>
    <div class="container">
      <div class="gallery-carousel owl-theme owl-carousel pnav-lftrgt">
        <?php foreach ($completed as $project): ?>
          <div class="col-12 position-relative">
            <div class="video-position position-relative" id="about-sec">
              <img src="<?= RS_IMGPATH ?><?=$project['comp_image'] ?>" alt="Completed Project" class="img-fluid w-100">
            </div>

            <div class="ongoing-text">
              <p class="mb-0 text-center"><span class="fw-bold" style="font-size: 19px;"><?=$project['comp_title'] ?></span><br>
              <?=$project['comp_location'] ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- why us section -->
<?php if (!empty($why_us) && is_array($why_us)): ?>
<section class="main-card-sec" id="service-sec">
  <div class="txt-title text-center rounded-pill" id="cn-h2">
    <h2 class="sec-title text-center mx-auto">Why Us?</h2>
  </div>
  <div class="ps-1">
    <ul class="org-icon my-4 fw-bold">
      <?php foreach ($why_us as $key => $value): ?>
        <?php if (!empty($value)): ?>
          <li>
              <i class="bi bi-chevron-right orange-icon"></i>
            <span><?= set_value($key, $value) ?></span>
          </li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<!-- why us section ends here -->
     <!-- Social media links section starts here -->
    <?php if (!empty($linkedin) || !empty($facebook) || !empty($instagram) || !empty($youtube)): ?>
        <section class="main-card-sec mb-3" id="social-link">
            <div class="container">
                <div class="social-link-sec">
                    <?php if (!empty($linkedin)): ?>
                        <div>
                            <a href="<?= $linkedin ?>" target="_blank">
                                <img src="<?= RS_IMGPATH ?>social-icons/linkedin-icon.svg" class="img-fluid">
                            </a>
                        </div>
                    <?php endif; ?>
        
                    <?php if (!empty($facebook)): ?>
                        <div>
                            <a href="<?= $facebook ?>" target="_blank">
                                <img src="<?= RS_IMGPATH ?>social-icons/facebook-icon.svg" class="img-fluid">
                            </a>
                        </div>
                    <?php endif; ?>
        
                    <?php if (!empty($instagram)): ?>
                        <div>
                            <a href="<?= $instagram ?>" target="_blank">
                                <img src="<?= RS_IMGPATH ?>social-icons/instagram-icon.svg" class="img-fluid">
                            </a>
                        </div>
                    <?php endif; ?>
        
                    <?php if (!empty($youtube)): ?>
                        <div>
                            <a href="<?= $youtube ?>" target="_blank">
                                <img src="<?= RS_IMGPATH ?>social-icons/youtube-icon.svg" class="img-fluid">
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

     <!-- Social media links section ends here -->
     <!-- By ezycrd section links  starts here -->
     <section class="p-0 pt-2 mb-5 btn-sec">
       <a href="https://www.ezycrd.com/" class="transprent-btns text-white mb-4" target="_blank"><small>By <span>ezycrd.com</span></small> </a>
     </section><!-- By ezycrd section links ends here -->
   </article><!--article ends here-->
   <footer><!--footer starts here-->
     <!-- navbar section starts here -->
     <div class="navbar-box-sec">
       <article id="business-card">
         <div class="main-card-sec bg-transparent">
           <ul class="nav nav-pills">
             <li class="nav-item">
               <a class="nav-link" href="<?= base_url('generate_vcf/'.(isset($name) ? $name : '')) ?>" download> <img src="<?= RS_IMGPATH ?>social-icons/user-circle-plus-icon.svg" class="me-2" alt="Save Contact" title="Save Contact"> Add to PhoneBook</a>
             </li>
             <li class="nav-item">
               <a class="nav-link" href="<?= base_url('generate_whatsapp/'.(isset($name) ? $name : '')) ?>" target="_blank"> <img src="<?= RS_IMGPATH ?>social-icons/whatsapp-icon.svg" class="me-2" alt="WhatsApp Chat" title="WhatsApp Chat"><span>Chat<span></a>
             </li>
           </ul>
         </div>
       </article>
     </div>
     <!-- navbar section ends here -->
     <!-- share section starts here -->
     <div class="share">
       <div class="share__header">
         <div class="plus"><img src="<?= RS_IMGPATH ?>/share.svg" alt="" /></div>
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
     <!-- share section starts here -->
     <!--AddToAny script-->
     <script>
       var a2a_config = a2a_config || {};
       a2a_config.onclick = 1;
     </script>
     <script async src="https://static.addtoany.com/menu/page.js"></script>
     <!-- AddToAny END -->
   </footer>
   <!-- footer ends here -->
   <!-- Optional JavaScript -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
   <script src="<?= S_JSPATH ?>main.js"></script>
   <script src="<?= S_JSPATH ?>owl.carousel.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/jquery@3.4.0/dist/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
   <script src="https://kit.fontawesome.com/b2eac06185.js" crossorigin="anonymous"></script>
   <!--End: Footer Includes-->

   <script>
     $(document).ready(function() {
       $('.gallery-carousel').owlCarousel({
         loop: true,
         margin: 10,
         nav: true,
         autoplay: false,
         slideTransition: 'linear',
         autoplayTimeout: 5000,
         autoplaySpeed: 9000,
         autoplayHoverPause: true,
         dots: false,
         navText: [
 "<i class='bi bi-chevron-left'></i>",
 "<i class='bi bi-chevron-right'></i>"
         ],
         responsive: {
           0: {
             items: 1
           }
         }
       })
     });
     $('.fancybox').fancybox({
       playSpeed: 1000,
       autoPlay: true,
       loop: true
     });
   </script>
 </body>
 <html>