<?php foreach ($dataList as $item){ ?>
<section class="about-card-sec mb-3" id="about-us-sec">
            <div class="title-box pb-3">
                <h3 class="text-center">About Us</h3>
            </div>
            <div class="container-fluid px-0">
                <div class="my-3 mx-4 position-relative">
                <p class="text-white"><?= $item['Description'] ?></p>
                    </div>
                </div>
            </div>
        </section>
        <?php } ?>
        <style>
        #about-us-sec .service2-icon-bg,#about-us-sec .service2-icon-bg2,#about-us-sec .service2-icon-bg3{position:absolute;top:50%;transform:translateY(-50%);z-index:-1;opacity:.3}#about-us-sec{padding:20px 0;background:#fff;background:var(--primary);position:relative;z-index:1}#about-us-sec .service2-icon-bg{right:-32%}#about-us-sec .service2-icon-bg2{right:-25%}#about-us-sec .service2-icon-bg3{right:-9%}#about-us-sec .title-box h3{font-weight:700;font-size:20px;line-height:150%;margin-top:-20px;margin-bottom:0;padding-top:13px;padding-bottom:10px;background:#fff}.about-card-sec{position:relative;margin-top:15px;overflow:hidden}
        </style>

