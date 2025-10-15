<?php include("../ezycrd-files/includes/config.php"); ?><!-- config file is included -->
<!doctype html>
<html>
<head>
    <title>{{NAME}} - {{DESIGNATION}}</title>
    <meta name="title" content="{{NAME}} - {{DESIGNATION}}" />
    <meta name="description" content="" />
    <?php include(S_INCLUDESPATH . "head.php"); ?>
</head>

<body>
    <article id="business-card" class="mb-2"><!--article starts here-->
        <!-- profile section starts -->
        <section class="main-card-sec pt-0 m-0 bg-white" id="profile-sec">
            <div class="main-content-box mt-3 position-relative">
                <div class="container d-flex justify-content-between flex-column">
    <div>
        <img src="<?= S_IMGPATH ?>{{LOGO}}" alt="Logo" class="logo img-fluid">
    </div>
    <div class="d-flex justify-content-end">
        <div class="text-center me-3">
            <img src="<?= S_IMGPATH ?>{{PROFILE}}" alt="Profile" class="img-fluid profile-photo">
            <h1 class="text-center text-white">{{NAME}}</h1>
            <p class="subtitle text-center text-white mb-0 opacity-75">{{DESIGNATION}}</p>
        </div>
    </div>
</div>

                <div class="background-profile">
                    <!-- <img src="<?= S_IMGPATH ?>profile-bg-small.svg" class="img-fluid" alt="Profile"> -->
                    <svg width="400" height="100" viewBox="0 0 400 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_5429_1185)">
                            <rect width="400" height="100" fill="white" />
                            <path d="M0 57.5459C0 57.5459 77.5 124.024 200 57.5459C322.5 -8.93241 400 57.5459 400 57.5459V382H0V57.5459Z" fill="#020177" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M198.685 36.9778C72.7945 97.8196 -1.81969 27.8959 -1.81969 27.8959L-2.8658 50.44C3.9142 55.7923 80.8106 112.907 198.576 48.7642C312.64 -13.3623 388.364 38.2654 399.172 46.4356L399.189 46.0598C399.189 46.0598 324.575 -23.8639 198.685 36.9778Z" fill="#CDA43B" />
                        </g>
                        <defs>
                            <clipPath id="clip0_5429_1185">
                                <rect width="400" height="100" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </div>
                <div class="contact-details-sec pt-5 primary-background">
                    <div class="container position-relative py-4">
                        <!--<div id="icon-bg"></div>-->
                        <div class="contact-details-with-icon">
                            <div class="icon phone"><a href="tel:+{{PHONE}}"><img src="<?= S_IMGPATH ?>call.svg" alt="Cell Number"></a></div>
                            <div class="content"><a href="tel:+{{PHONE}}" class="text-white">{{PHONE}}</a></div>
                        </div>
                        <div class="contact-details-with-icon my-4">
                            <div class="icon email"><a href="mailto:{{EMAIL}}"><img src="<?= S_IMGPATH ?>email.svg" alt="Email"></a></div>
                            <div class="content"><a href="mailto:{{EMAIL}}" class="text-white">{{EMAIL}}</a></div>
                        </div>
                        <div class="contact-details-with-icon">
                            <div class="icon address"><a href="https://maps.app.goo.gl/{{MAP_LINK}}" target="_blank"><img src="<?= S_IMGPATH ?>direction-icon.svg" alt="Location"></a></div>
                            <div class="content address-content"><a href="https://maps.app.goo.gl/{{MAP_LINK}}" class="text-white" target="_blank">{{ADDRESS}}</a></div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="profile-divider"></div>
        </section>
        <!-- profile section ends -->
        <!-- Connect Now section starts -->
        <section class="main-card-sec pb-3 mb-0 bg-white" id="link-sec">
            <h3 class="text-center d-block mx-auto my-2">Connect Now</h3>
            <div class="main-card-sec p-0 position-relative" id="other-links">
                <ul>
                    <li><a href="{NAME}.vcf" download><img class="img-fluid rounded-circle me-2" src="<?= S_IMGPATH ?>social-icons/user-circle-plus-icon.svg" alt="Add To Contact">Add to PhoneBook</a></li>
                    <li><a href="whatsapp.php" target="_blank"><img src="<?= S_IMGPATH ?>social-icons/whatsapp-icon.svg" alt="whatsapp" title="whatsapp" class="me-2"><span>Whatsapp Chat</span></a></li>
                    <li><a href="https://maps.app.goo.gl/{{MAP_LINK}}" target="_blank"><img src="<?= S_IMGPATH ?>social-icons/map-location-icon.svg" alt="Direction" title="Direction" class="me-2"><span>View Location</span></a></li>
                    <li><a href="{{WEBSITE}}" target="_blank"><img class="img-fluid rounded-circle me-2" src="<?= S_IMGPATH ?>social-icons/globe-icon.svg" alt="Website"><span>Website Link</span></a></li>
                </ul>
            </div>
        </section>
        <!-- Connect Now section ends -->
       <section class="main-card-sec mb-3" id="about-sec-2"> <!-- About us  section starts here -->
            <div class="title-box">
                <h3 class="text-center mb-3">About Us</h3>
                <h6 class="text-center text-white title-box mb-3 fw-bold">{{TITLE}}</h6>
            </div>
            <div class="container mb-3"><!--About organisation-->
                <p class="mb-2">{{DESCRIPTION}}</p>
            </div><!--About organisation ends-->    
        </section> <!-- About us  section ends here --> 
        <!-- Product & services  section starts here -->
<section class="main-card-sec" id="service-sec-1">
  <div class="title-box">
    <h3 class="text-center mx-auto mb-4">Products & Services</h3>
    </div>
    <div class="container p-0 mb-2">
        <ul class="org-icon">
            <li>{{PRODUCT_SERVICES}}</li>
        </ul>
    </div>
</section> 
<!--Product & services  section ends here -->
      
        <!-- Social media links section starts here-->
        <section class="main-card-sec mb-3 bg-white" id="social-link">
            <div class="container">
                <div class="social-link-sec">
                    <div>
                        <a href="{{FACEBOOK}}" target="_blank"><img src="<?= S_IMGPATH ?>social-icons/facebook-icon.svg" class="img-fluid"></a>
                    </div>
                    <div>
                        <a href="{{INSTAGRAM}}" target="_blank"><img src="<?= S_IMGPATH ?>social-icons/instagram-icon.svg" class="img-fluid"></a>
                    </div>
                    <div>
                        <a href="{{LINKEDIN}}" target="_blank"><img src="<?= S_IMGPATH ?>social-icons/linkedin-icon.svg" class="img-fluid"></a>
                    </div>
                    <div>
                        <a href="{{YOUTUBE}}" target="_blank"><img src="<?= S_IMGPATH ?>social-icons/youtube-icon.svg" class="img-fluid"></a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Social media links section ends here -->
    </article>
</body>
</html>
