<?php foreach ($dataList as $item){ ?>
<section style="z-index:2" class="main-card-sec position-relative mb-3" id="product-services-sec">
        <img src="../ezycrd-files/images/ps_layout_9/shape.png" class="position-absolute end-0 rotate" style="z-index:-1">
        <div class="container-fluid px-4">
            <div class="title-box pb-3">
                <h3 class="text-end text-white text-uppercase fs-6"><?= $item['title'] ?></h3>
            </div>
            <img src="../ezycrd-files/images/<?= $item['image'] ?>" class="mx-auto d-block img-fluid p-0 m-0">
            <p class="my-3 text-white"><?= $item['description'] ?></p>
        </div>
        </section>
        <?php } ?>
<style>
    #product-services-sec{padding:20px 0;background:var(--light);color:var(--secondary)}#product-services-sec .title-box h3{color:var(--white);font-weight:700;font-size:20px;line-height:150%;padding-bottom:0;margin-bottom:0}.service-bg{background-color:var(--secondary);width:fit-content;border-radius:15px;display:inline-block;padding:5px 20px;color:var(--white)}#product-services-sec img.rotate{top:20%}.rotate{transform:rotate(180deg)}.ps-part{background:var(--primary);padding:20px}.ps-part h6{text-align:center;color:var(--white)}
</style>