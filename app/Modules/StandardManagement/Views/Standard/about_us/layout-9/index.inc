<?php foreach ($dataList as $item){ ?>
<section class="main-card-sec mb-3" id="about-us-sec">
        <div class="title-box">
            <h3 class="text-center text-black mb-3 text-white">About us</h3>
        </div>
        <div class="container mb-3 text-white"><!--About organisation-->
            <p class="ms-2 mb-4 pb-3"><?= $item['Description'] ?></p>
        </div>
        <div class="mt-3">
            <div class="au-sec">
                <div class="container">
                    <div class="icon">
                        <a>
                            <div class="icon-bg-vision  text-center mx-auto"><img src="../ezycrd-files/images/au_layout_9/vision-2.svg"
                                    class="w-75 mt-2"></div>
                            <h4 class="m-3 mb-0 text-center text-white"> Vision </h4>
                            <p class="ms-2 p-3 text-white"><?= $item['vision_descp'] ?></p>
                        </a>
                    </div>
                    <div class="icon mt-3 mb-3 text-white">
                        <a>
                            <div class="icon-bg-vision text-center mx-auto"><img src="../ezycrd-files/images/au_layout_9/mission-2.svg"
                                    class="w-75 mt-2"></div>
                            <h4 class="m-3 mb-0 text-center text-white"> Mission </h4>
                            <p class="ms-2 p-3 text-white"><?= $item['mission_descp'] ?></p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </section>
        <?php } ?>
    <style>
        #about-us-sec{background-color:var(--primary)}.b-line-3{background:var(--primary);height:5px}.b-line-4{background:var(--secondary);height:7px}.listitem{margin:10px;color:var(--dark)}.listitem-icon{float:left;position:relative;z-index:1;margin-right:5px;font-size:20px;color:var(--white)}
    </style>