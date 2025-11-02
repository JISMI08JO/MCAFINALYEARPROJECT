<?php foreach ($dataList as $item){ ?>
<section class="about-card-sec" id="about-us-sec">
        <h2 class="text-center">About Us</h2>
            <div class="container pt-3">
                <p class="mb-3"><?= $item['Description'] ?></p>
            </div>
    </section>
<?php } ?>

    <style>
    h2,p{font-family:Rokkitt,serif}#about-us-sec{background:var(--white)}#about-us-sec .about-title{margin-top:-60px;z-index:99;position:relative}.about-card-sec{color:var(--white);position:relative;background-color:var(--white);padding:20px 0;margin-top:20px;overflow:hidden;z-index:999}p{color:var(--black);font-size:20px;line-height:25px;margin-bottom:5px}h2{color:var(--primary);text-align:center;line-height:150%;margin-bottom:0;font-weight:700;font-size:24px}
    </style>