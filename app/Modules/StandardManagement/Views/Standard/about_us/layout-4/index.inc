<?php foreach ($dataList as $item){ ?>
<section class="mb-3" id="about-us-sec">
         <div class="title-box">
            <h3 class="text-center mb-3">About Us</h3>
         </div>
         <div class="container ">
            <p class="ms-2 mb-2"><?= $item['Description'] ?></p>
         </div>
       </section>
       <?php } ?>
       <style>
        #about-us-sec{padding:20px 0;background:#fff;position:relative;margin-top:15px;overflow:hidden}#about-us-sec .title-box h3{color:var(--secondary)!important;font-weight:700;font-size:20px;line-height:150%;padding-bottom:0;margin-bottom:0}
        </style>