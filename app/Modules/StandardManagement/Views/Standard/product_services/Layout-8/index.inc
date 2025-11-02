<section class="product-services-card-sec p-0 pb-2" id="product-services-sec">
        <div class="">
            <div id="content-box">
                <div class="txt-title mb-3">
                    <h2>Our <span>Products</span></h2>
                </div>
                <?php foreach ($dataList as $item): ?>
                <img src="../ezycrd-files/images/<?= $item['image'] ?>" 
                     class="img-fluid mb-3 prod-img-right border-radius-left">
                <div class="box-item">
                    <div class="text-content">
                        <p class="pb-2"><img src="../ezycrd-files/images/ps_layout_8/prod-title-icon.svg" class="me-3" alt="Cabinet Handles"> <b><?= $item['title'] ?></b></p>
                        <p><?= $item['description'] ?></p>
                    </div>
                </div>
                <div class="bb-line"></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <style>
    .product-services-card-sec{color:var(--white);position:relative;background-color:var(--white);padding:20px 0;margin-top:20px;overflow:hidden;z-index:999}#product-services-sec #content-box{background:0 0;margin:15px 0}#product-services-sec #content-box .box-item{display:flex;flex-direction:row;align-items:start;margin-bottom:10px;padding:0 15px 0 50px}#product-services-sec #content-box .box-item .text-content p{font-weight:400;line-height:23px;text-align:left;margin-bottom:0}#product-services-sec #content-box .picture img{width:25px;max-width:30px;display:block}#product-services-sec #content-box .prod-img-right{width:90%;display:block;margin-left:auto}#product-services-sec #content-box .prod-img-left{width:90%;display:block;margin-right:auto}#product-services-sec #content-box .border-radius-right{border-radius:0 50px 50px 0;box-shadow:-4px 3px 5px 0 rgba(0,0,0,.25);padding:0}#product-services-sec #content-box .border-radius-left{border-radius:50px 0 0 50px;box-shadow:4px 3px 5px 0 rgba(0,0,0,.25);padding:0}
    </style>