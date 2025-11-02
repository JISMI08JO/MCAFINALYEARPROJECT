<section class="" id="product-services-sec"> 
          <div class="title-box pb-2 d-flex justify-content-center">
            <h3 class="text-center yellow">Product Services</h3>
          </div>
          <div class="container-fluid px-0 ">
            <div class="col-lg-12">
              <div class="row g-3">
              <?php foreach ($dataList as $item): ?>
              <div class="col-md-12">
                  <div class="row g-0">
                  <div class="col-sm-5 col-5">
                      <img src="../ezycrd-files/images/<?= $item['image'] ?>" alt="our-offerings" class="img-fluid p-2">
                    </div>
                    <div class="col-sm-7 col-7 d-flex flex-column justify-content-center align-items-center">
                      <p class="text-black mb-0"><?= $item['description'] ?></p>
                      <p class="line"></p>
                    </div>
                  </div>
                </div>
                <div class="line"></div>
                <?php endforeach; ?>
                <div class="line"></div>
              </div>
            </div>
          </div>
      </section>
      <style>
        #product-services-sec{padding:20px 0;background:var(--primary) url(../images/my-expertise-bg.png);position:relative;margin-top:20px;overflow:hidden;border-radius:15px}#product-services-sec .title-box h3{font-weight:700;font-size:20px;line-height:150%;padding-bottom:0;margin-bottom:0}
      </style>