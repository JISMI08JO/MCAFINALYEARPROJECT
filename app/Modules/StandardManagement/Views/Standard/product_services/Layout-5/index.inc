<section class="main-card-sec mb-3" id="product-services-sec">
            <div class="title-box pb-3">
                <h3 class="text-center text-white">Product & Services</h3>
            </div>
            <div class="container-fluid px-0">
                <div class="my-3 mx-4 position-relative">
                    <?php foreach ($dataList as $item){ ?>
                    <div class="service-item1 d-flex flex-row align-items-center">
                        <div class="bg-icon1 flex-shrink-0 mb-3">
                            <img src="../ezycrd-files/images/<?= $item['icon'] ?>">
                        </div>
                        <div class="ms-2 me-2">
                            <p class="text-white"><?= $item['features'] ?></p>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <style>
       #product-services-sec{padding:20px 0;background:var(--primary) url(../images/ps_layout_5/my-expertise-bg.png)}#product-services-sec .title-box h3{font-weight:700;font-size:20px;line-height:150%;padding-bottom:0;margin-bottom:0}.service-item1 .bg-icon1{width:42px}
        </style>