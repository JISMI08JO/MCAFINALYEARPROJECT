<?php foreach ($dataList as $item){ ?>
<section class="pt-0 mb-3" id="about-us-sec">    
            <div class="text-center"> 
                <img src="../ezycrd-files/images/<?= $item['image'] ?>" class="img-fluid bg-white">
            </div>
            <div class="container mt-3 ">
                <div>
                    <p class="text-black"><?= $item['Description'] ?></p>
                </div>
            </div>
        </section>
<?php } ?>
        <style>
        #about-us-sec{margin-top:10px;background:var(--primary)!important;position:relative;padding:20px 0;overflow:hidden;border-radius:15px}
        </style>