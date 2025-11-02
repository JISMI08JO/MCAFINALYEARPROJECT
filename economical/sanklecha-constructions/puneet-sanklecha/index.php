<?php include("../ezycrd-files/includes/config.php"); ?><!-- config file is included -->
<!doctype html>
<html>

<head>
    <title>Puneet Sanklecha - Director</title>
    <meta name="title" content="Puneet Sanklecha - Director" />
    <meta name="description" content="" />
    <?php include(S_INCLUDESPATH . "head.php"); ?>
</head>

<body>
    <article id="business-card" class="mb-2">
        <!-- profile section starts -->
        <section class="main-card-sec pt-0 m-0 bg-white" id="profile-sec">
            <div class="main-content-box mt-3 position-relative">
                <div class="container d-flex justify-content-between flex-column">
                    <div>
                        <img src="<?= S_IMGPATH ?>" alt="Logo" class="logo img-fluid">
                    </div>
                    <div class="d-flex justify-content-end">
                        <div class="text-center me-3">
                            <img src="<?= S_IMGPATH ?>" alt="Profile" class="img-fluid profile-photo">
                            <h1 class="text-center text-white">Puneet Sanklecha</h1>
                            <p class="subtitle text-center text-white mb-0 opacity-75">Director</p>
                        </div>
                    </div>
                </div>

               <div class="background-profile" 
                    style="--primary: ; --secondary: ; background: url('<?= S_IMGPATH ?>') center/cover no-repeat; width: 400px; height: 100px; border-radius: 0px;">
                    <svg width="400" height="100" viewBox="0 0 400 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_5429_1185)">
                            <rect width="400" height="100" fill="white" />
                            <path d="M0 57.5459C0 57.5459 77.5 124.024 200 57.5459C322.5 -8.93241 400 57.5459 400 57.5459V382H0V57.5459Z" fill="var(--primary)" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M198.685 36.9778C72.7945 97.8196 -1.81969 27.8959 -1.81969 27.8959L-2.8658 50.44C3.9142 55.7923 80.8106 112.907 198.576 48.7642C312.64 -13.3623 388.364 38.2654 399.172 46.4356L399.189 46.0598C399.189 46.0598 324.575 -23.8639 198.685 36.9778Z" fill="var(--secondary)" />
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
                            <div class="icon phone"><a href="tel:+9822571710"><img src="<?= S_IMGPATH ?>call.svg"
                                        alt="Cell Number"></a></div>
                            <div class="content"><a href="tel:+9822571710" class="text-white">9822571710</a></div>
                        </div>
                        <div class="contact-details-with-icon my-4">
                            <div class="icon email"><a href="mailto:puneet@sanklecha.in"><img src="<?= S_IMGPATH ?>email.svg"
                                        alt="Email"></a></div>
                            <div class="content"><a href="mailto:puneet@sanklecha.in" class="text-white">puneet@sanklecha.in</a></div>
                        </div>
                        <div class="contact-details-with-icon">
                            <div class="icon address"><a href="" target="_blank"><img
                                        src="<?= S_IMGPATH ?>direction-icon.svg" alt="Location"></a></div>
                            <div class="content address-content"><a href="" class="text-white"
                                    target="_blank">Mumbai Naka, Matoshree Nagar, Nashik,</a></div>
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
                    <li><a href="puneet-sanklecha.vcf" download><img class="img-fluid rounded-circle me-2"
                                src="<?= S_IMGPATH ?>social-icons/user-circle-plus-icon.svg" alt="Add To Contact">Add to
                            PhoneBook</a></li>
                    <li><a href="whatsapp.php" target="_blank"><img src="<?= S_IMGPATH ?>social-icons/whatsapp-icon.svg"
                                alt="whatsapp" title="whatsapp" class="me-2"><span>Whatsapp Chat</span></a></li>
                    <li><a href="" target="_blank"><img
                                src="<?= S_IMGPATH ?>social-icons/map-location-icon.svg" alt="Direction"
                                title="Direction" class="me-2"><span>View Location</span></a></li>
                    
                     <li><a href="https://www.sanklecha.in/" target="_blank">
                        <img class="img-fluid rounded-circle me-2" src="../ezycrd-files/images/social-icons/globe-icon.svg" alt="Website"><span>Website Link</span></a>
                    </li>
                
                </ul>
            </div>
        </section>
        <?php include(S_INCLUDESPATH . "au.php"); ?> <!-- About us  section included here -->
        <?php include(S_INCLUDESPATH . "ps.php"); ?> <!--Product & Services section included here -->

        <!-- Social media links section starts here-->

        

        <!-- Social media links section ends here -->
        <!-- Social media links section ends here     inc changes   -->
        <!-- By ezycrd section links  starts here -->
        <section class="p-0 mb-5 btn-sec text-right">
            <a href="https://www.ezycrd.com/" class="transprent-btns text-white mb-4" target="_blank"><small>By
                    <span>ezycrd.com</span></small> </a>
        </section><!-- By ezycrd section links ends here -->
    </article><!--article ends here-->
    <footer><!--footer starts here-->
        <!-- navbar section starts here -->
        <div class="navbar-box-sec">
            <article id="business-card">
                <div class="main-card-sec bg-transparent">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link" href="puneet-sanklecha.vcf" download> <img
                                    src="<?= S_IMGPATH ?>social-icons/user-circle-plus-icon.svg" class="me-2"
                                    alt="Save Contact" title="Save Contact"> Add to Phonebook</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="whatsapp.php" target="_blank"> <img
                                    src="<?= S_IMGPATH ?>social-icons/whatsapp-icon.svg" class="me-2"
                                    alt="WhatsApp Chat" title="WhatsApp Chat"><span>Chat<span></a>
                        </li>
                    </ul>
                </div>
            </article>
        </div>
        <!-- navbar section ends here -->
        <!-- share section starts here -->
        <div class="share">
            <div class="share__header">
                <div class="plus"><img src="<?= S_IMGPATH ?>share.svg" alt="" /></div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script>
        var ShareModule = (function () {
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
                    $(".item").each(function (index) {
                        var elem = this;
                        (function (i, elem) {
                            setTimeout(function () {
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