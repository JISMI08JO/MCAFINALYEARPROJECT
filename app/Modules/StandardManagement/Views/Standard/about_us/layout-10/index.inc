<?php foreach ($dataList as $item){ ?>
<section class="main-card-sec mb-3" id="about-us-sec">
        <div class="title-box">
            <h3 class="text-center mb-3">About us</h3>
        </div>
        <div class="container mb-3 text-dark">
            <p class=" ms-2 mb-4 pb-3"><?= $item['Description'] ?></p>
        </div>
        <div class="mt-3">
            <div class="au-sec">
                <div class="container">
                    <div class="icon">
                        <a>
                            <div class="icon-bg-vision text-center mx-auto my-3"><img src="../ezycrd-files/images/au_layout_10/vision-2.svg"
                                    class="w-75 mt-2"></div>
                            <h4 class="m-3 mb-0 text-center text-white"> Vision </h4>
                            <p class="ms-2 p-3"><?= $item['vision_descp'] ?></p>
                        </a>
                    </div>
                    <div class="icon mt-3 mb-3">
                        <a>
                            <div class="icon-bg-vision text-center mx-auto my-3"><img src="../ezycrd-files/images/au_layout_10/mission-2.svg"
                                    class="w-75 mt-2"></div>
                            <h4 class="m-3 mb-0 text-center text-white"> Mission </h4>
                            <p class="ms-2 p-3"><?= $item['mission_descp'] ?></p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </section>
    <?php }?>
<style>
    #about-us-sec{padding:20px 0;background:var(--light)}#about-us-sec .title-box h3{color:var(--primary)!important;font-weight:700;font-size:27px;line-height:150%;padding-bottom:0;margin-bottom:0}.au-sec .icon{display:flex;align-items:center;margin-right:5px}.au-sec .icon a{margin:auto;width:355px;height:fit-content;border-radius:30px;display:block;background:var(--primary)}.au-sec .icon a img{width:50px;height:50px;margin:5px auto auto;display:block}.au-sec .icon a h2,.au-sec .icon a p{color:var(--white)!important}
</style>