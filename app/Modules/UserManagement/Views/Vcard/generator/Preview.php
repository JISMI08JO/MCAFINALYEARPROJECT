
    
    <?php include("ezycrd-files/includes/header.php"); 
    // Extract $data to use its values as variables
        if (isset($data) && is_array($data)) {
            extract($data);
        }

        // Include the style file
        include("/home1/imaginew/public_html/ezycrd-tool/app/Modules/UserManagement/Views/Vcard/generator/Style.php"); 
        ?>
        <head>
        
            <title><?= set_value('name', $name) ?> - <?= set_value('designation', $designation) ?></title>
            <meta name="title"
                content="<?= set_value('name', $name) ?> - <?= set_value('designation', $designation) ?>" />
            <meta name="description" content="" />

        </head>

        <body>
            <article id="business-card" class="mb-2"><!--article starts here-->
                <!-- profile section starts -->
                <section class="main-card-sec pt-0 m-0 bg-white" id="profile-sec">
                    <div class="main-content-box mt-3 position-relative">
                        <div class="container d-flex justify-content-between flex-column">
                            <div>
                                <img src="../../images/<?= set_value('logo', $logo) ?>" alt="Logo"
                                    class="logo img-fluid">
                            </div>
                            <div class="d-flex justify-content-end">
                                <div class="text-center me-3">
                                    <img src="../../images/<?= set_value('profile', $profile) ?>" alt="Profile"
                                        class="img-fluid profile-photo">
                                    <h1 class="text-center text-white"><?= set_value('name', $name) ?></h1>
                                    <p class="subtitle text-center text-white mb-0 opacity-75">
                                        <?= set_value('designation', $designation) ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="background-profile" style="background: url('../../images/<?= set_value('background_img', $background_img) ?>') center/cover no-repeat; width: 400px; height: 100px; border-radius: 0px;"></div>
                        <div class="contact-details-sec pt-5 primary-background">
                            <div class="container position-relative py-4">
                                <!--<div id="icon-bg"></div>-->
                                <div class="contact-details-with-icon">
                                    <div class="icon phone"><a href="#"><img
                                                src="../../images/call.svg" alt="Cell Number"></a></div>
                                    <div class="content"><a href="#"
                                            class="text-white"><?= set_value('phone', $phone) ?></a></div>
                                </div>
                                <div class="contact-details-with-icon my-4">
                                    <div class="icon email"><a href="#"><img
                                                src="../../images/email.svg" alt="Email"></a></div>
                                    <div class="content"><a href="#"
                                            class="text-white"><?= set_value('email', $email) ?></a></div>
                                </div>
                                <div class="contact-details-with-icon">
                                    <div class="icon address"><a 
                                            href="#"
                                            target="_blank"><img src="../../images/direction-icon.svg"
                                                alt="Location"></a></div>
                                    <div class="content address-content"><a href="#"
                                            class="text-white" target="_blank"><?= set_value('address', $address) ?></a>
                                    </div>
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
                            <li><a href="#" download><img class="img-fluid rounded-circle me-2"
                                        src="../../images/user-circle-plus-icon.svg"
                                        alt="Add To Contact">Add to PhoneBook</a></li>
                            <li><a href="#" target="_blank"><img
                                        src="../../images/whatsapp-icon.svg" alt="whatsapp"
                                        title="whatsapp" class="me-2"><span>Whatsapp Chat</span></a></li>
                            <li><a href="#" target="_blank"><img
                                        src="../../images/map-location-icon.svg" alt="Direction"
                                        title="Direction" class="me-2"><span>View Location</span></a></li>
                            <li><a href="#" target="_blank"><img
                                        class="img-fluid rounded-circle me-2"
                                        src="../../images/globe-icon.svg" alt="Website"><span>Website
                                        Link</span></a></li>
                        </ul>
                    </div>
                </section>
                <!-- Connect Now section ends -->
                <section class="main-card-sec mb-3" id="about-sec-2"> <!-- About us  section starts here -->
                    <div class="title-box">
                        <h3 class="text-center mb-3">About Us</h3>
                        <h6 class="text-center text-white title-box mb-3 fw-bold"><?= set_value('title', $title) ?></h6>
                    </div>
                    <div class="container mb-3"><!--About organisation-->
                        <p class="mb-2"><?= set_value('description', $description) ?></p>
                    </div><!--About organisation ends-->
                </section> <!-- About us  section ends here -->
                <!-- Product & services  section starts here -->
                <section class="main-card-sec" id="service-sec-1">
                    <div class="title-box">
                        <h3 class="text-center mx-auto mb-4">Products & Services</h3>
                    </div>
                    <div class="container p-0 mb-2">
                        <ul class="org-icon">
                        <div>
                            <?= nl2br($productServicesList) ?>
                        </div>
                        </ul>
                    </div>
                </section>
                <!--Product & services  section ends here -->

                <!-- Social media links section starts here-->
                <section class="main-card-sec mb-3 bg-white" id="social-link">
                    <div class="container">
                        <div class="social-link-sec">
                            <div>
                                <a href="#" target="_blank"><img
                                        src="../../images/facebook-icon.svg" class="img-fluid"></a>
                            </div>
                            <div>
                                <a href="#" target="_blank"><img
                                        src="../../images/instagram-icon.svg" class="img-fluid"></a>
                            </div>
                            <div>
                                <a href="#" target="_blank"><img
                                        src="../../images/linkedin-icon.svg" class="img-fluid"></a>
                            </div>
                            <div>
                                <a href="#" target="_blank"><img
                                        src="../../images/youtube-icon.svg" class="img-fluid"></a>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Social media links section ends here -->
            <!-- By ezycrd section links  starts here -->
        <section class="p-0 mb-5 btn-sec text-right">
            <a href="#" class="transprent-btns text-white mb-4" target="_blank"><small>By <span>ezycrd.com</span></small> </a>
        </section><!-- By ezycrd section links ends here -->
    </article><!--article ends here-->
    <footer><!--footer starts here-->
        <!-- navbar section starts here -->
        <div class="navbar-box-sec">
            <article id="business-card">
                <div class="main-card-sec bg-transparent">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link" href="#" download> <img src="../../images/user-circle-plus-icon.svg" class="me-2" alt="Save Contact" title="Save Contact"> Add to Phonebook</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" target="_blank"> <img src="../../images/whatsapp-icon.svg" class="me-2" alt="WhatsApp Chat" title="WhatsApp Chat"><span>Chat<span></a>
                        </li>
                    </ul>
                </div>
            </article>
        </div>
        <!-- navbar section ends here -->
        <!-- share section starts here -->
        <div class="share">
            <div class="share__header">
                <div class="plus"><a href="#"><img src="../../images/share.svg"></a></div>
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

    <!-- Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <p> This is only a preview. Links are not working.</p>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    </div>
  </div>
</div>


<script>
    $(document).ready(function () {
        // Add click event to all <a href="#"> elements
        $('a[href="#"]').on('click', function (e) {
            e.preventDefault(); // Prevent the default behavior of the link
            // Show the Bootstrap modal
            $('#previewModal').modal('show');
        });
    });
</script>

        </body>

        </html>
 