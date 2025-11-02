<?php foreach ($dataList as $item): ?>
<section class="about-card-sec pt-0" id="about-us-sec">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h2 class="col-12 mx-auto pt-4 pb-2 text-center">
                            <span>About Us</span>
                        </h2>
                    </div>
                    <div class="col-12">
                        <div class="col-12 d-block mx-auto  pb-3 text-center">
                            <img src="../ezycrd-files/images/<?= $item['image'] ?>" alt="About Us">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-3">
                            <p class="fw-bold text-center" id="about-title"><?= $item['Title'] ?></p>
                            <p class="text-justify p-0"><?= $item['Description'] ?></p>
                        </div>
                    </div>
                </div>
                <div class="list" id="about-list-services">
                    <h2 class="text-center">Features</h2>
                    <ul>
                    <?php
                        $features = $item['features']; // Example: "Feature1 | Feature2 | Feature3"
                        $features_array = explode('|', $features);
                    ?>
                    <?php foreach ($features_array as $feature): ?>
                        <li class="m-4 ps-3 pe-3"><?= trim($feature) ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
        </section>
        <section class="z-10 position-relative mt-4">
            <div class="about-card-sec p-0 bg-card m-0 pt-3">
                <div id="triangle-topleft"></div>
                <div class="position-relative overflow-hidden w-100 my-3 container">
                    <div class="overlay-box">
                        <div class="icon-box">
                            <img src="../ezycrd-files/images/au_layout_1/mission.png" alt="Our Mission" class="mx-auto d-block v-m-img">
                        </div>
                        <div class="title-box mb-0 p-0">
                            <h2 class="text-center mt-3" id="about-title">Our <span>Mission</span></h2>
                        </div>
                        <p class="text-justify"><?= $item['mission_descp'] ?></p>
                    </div>
                </div>
            </div>
        </section>
        <?php endforeach; ?>
        <style>
            #about-us-sec .blue-text,h2{font-style:normal;font-weight:700;letter-spacing:.15px}#about-title,h2{color:var(--tertiary)}#about-us-sec .blue-text{color:#2e3142;line-height:21px}.about-card-sec{color:#fff;position:relative;margin-top:15px;overflow:hidden;background-color:#24251f}h2{font-family:"Montserrat Alternates",sans-serif;font-size:22px;line-height:22px}#about-list-services ul li::marker{content:"▶"}ol,ul{list-style:none;padding:0;margin:0}
        </style>