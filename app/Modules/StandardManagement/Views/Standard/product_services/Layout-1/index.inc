<section class="products-card-sec pb-0 mb-3" id="product-services-sec">
            <h2 class="text-center text-bold pt-2" id="our-services">Our Services</h2>
                  <div class="container-fluid mt-0">
                    <div class="row">
                      <div class="col-md-12 px-3 mx-auto text-white">
                      <?php foreach ($dataList as $item): ?>
                        <div class="service-cards mb-4">
                          <div>
                            <div>
                              <p class="text-center" id="ps-1"><?= $item['title'] ?></p>
                              <img src="../ezycrd-files/images/<?= $item['image']?>" alt="" class="img-fluid mb-3" />
                              <div>
                                <p class="mb-4"><?= $item['description'] ?></p>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                  </div>
                </div>
      </section>
      <style>
      #product-services-sec .service-cards .card .card-body h2,#product-services-sec .service-cards .card .card-body p{font-style:normal;font-weight:400;line-height:21px;letter-spacing:.15px;color:#fff}#product-services-sec{background:var(--primary)}#product-services-sec a{text-decoration:none!important;outline:0!important}#product-services-sec .card{background-color:transparent!important;border:none;border-bottom:2px dashed #0f0;border-radius:0}#product-services-sec .service-cards{margin:0;text-align:center}#product-services-sec .service-cards .card:hover{transform:translateY(-10px)}#product-services-sec .service-cards .card img{margin:0 auto;height:auto;transition:.35s;border-radius:0;transform:translateZ(10px)}#product-services-sec .service-cards .card .card-body{overflow:hidden;max-height:100%;transition:.55s;padding:0}#product-services-sec .service-cards .card .card-body h2{text-align:center}#product-services-sec .service-cards .card .card-body .line2{width:51%;margin:auto auto 8px;background-color:#f3f3f3;height:3px}#product-services-sec .service-cards .card .card-body p b{color:#fff}#ps-1,#ps-2,#ps-3{color:var(--tertiary)!important;font-size:18px}#os-2 ul li::marker{content:"▶"}.products-card-sec{color:#fff;position:relative;margin-top:15px;overflow:hidden;background-color:#24251f}
      </style>