        <section class="products-card-sec p-0 pb-2 bg-clr2" id="product-services-sec">
            <div class="container px-0">
                <div id="content-box">
                    <div class="">
                        <h3 class="text-center title my-2">Our Services</h3>
                    </div>
                    <?php foreach ($dataList as $item): ?>
                    <div class="box-item">
                        <div class="picture">
                            <div class="image-container">
                                <img src="" alt="">
                            </div>
                        </div>
                        <div class="text-content text-white me-2">
                            <p><?= $item['features'] ?></p>
                        </div>
                    </div>
                    <div class="bb-line"></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
<style>
.products-card-sec{position:relative;margin-top:15px;overflow:hidden}#product-services-sec #content-box{background:0 0;margin:15px 0}.bb-line{border-bottom:2px dotted #fff;margin:15px 0}#product-services-sec #content-box h2{color:#000!important}#product-services-sec #content-box .product-services-sec-subtitle{color:#002bd8;text-align:center;font-family:Poppins,sans-serif;font-size:20px;font-style:normal;font-weight:600;line-height:32px}#product-services-sec #content-box .box-item{display:flex;flex-direction:row;align-items:center;margin-bottom:10px}#product-services-sec #content-box .title-box{color:var(--primary);font-size:24px}#product-services-sec #content-box .box-item .text-content p{font-weight:400;font-size:15px;text-align:left;margin-bottom:0}@media (max-width:400px){#product-services-sec #content-box .box-item .text-content p{font-size:16px}}#product-services-sec #content-box .title{font-size:24px;color:#fff}.bg-clr,.bg-clr1{background-color:var(--primary)}.bg-clr2{background-color:var(--tertiary);background-image:url(ezycrd-files/images/ps_layout_10/our-services-element.png);background-size:cover}.bg-clr3{background-color:var(--secondary)}.icon-bg-vision{height:90px;width:90px;background:var(--fifth);border-radius:60px;display:block;align-content:center}.bg-card{background-color:var(--fourth)}@media (min-width:320px) and (max-width:425px){.profile-photo{position:relative;top:13px}}.image-container{position:relative;width:91px;height:55px;background:url(../ezycrd-files/images/<?= $item['icon'] ?>) center center/cover no-repeat;right:11px}.image-container img{position:relative;z-index:1;width:33%;left:50px;top:11px}.image-container1{position:relative;width:24px;height:24px;background:url(ezycrd-files/images/elements.svg) center center/cover no-repeat;right:0}.image-container1 img{position:relative;z-index:1;width:80%;left:0;top:1px}.vastu{border:2px solid var(--primary);border-radius:22px}</style>