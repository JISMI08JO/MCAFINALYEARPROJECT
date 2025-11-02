<section class="mb-3 mt-0" id="about-us-sec">
        <div class="title-box">
            <h3 class="text-center mb-3">About Us</h3>
        </div>
        <div class="mt-3">
            <div class="au-sec">
                <div class="container-fluid p-0">
                <?php
                    $counter = 1;  
                    foreach ($dataList as $item): 
                    $className = match($counter) {
                    1 => 'one',
                    2 => 'two mt-3 mb-3',
                    3 => 'three mt-3 mb-3',
                    4 => 'four mt-3 mb-3',
                    5 => 'five mt-3 mb-3',
                    6 => 'six mt-3 mb-3',
                    default => 'one' 
                };  
                    ?>
                    <div class="<?= $className ?>">
                        <a>
                            <div class="bg-background text-center mx-auto">
                                <img src="../ezycrd-files/images/<?=$item['image']?>" class="mt-4">
                            </div>
                            <h3 class="m-3 text-center mb-0 fs-4"><?= $item['Title'] ?></h3>
                            <p class="ms-2 p-3 text-center"><?= $item['Description'] ?></p>
                        </a>
                    </div>
                    
                    <?php 
                    $counter++; 
                    if ($counter > 6) $counter = 1;
                    endforeach; ?>
                    <div class="gradient-divider"></div>
            </div>
        </div>
    </section> 
    <style>
    #about-us-sec{padding:20px 0;background:var(--lightbg)}#about-us-sec .title-box h3{color:var(--primary)!important;font-size:23px;font-style:normal;font-weight:650;line-height:25px}.au-sec .icon{display:flex;align-items:center;margin-right:5px}.au-sec .icon a{margin:auto;width:355px;height:fit-content;border-radius:30px;display:block}.au-sec .icon a img{margin:5px auto auto;display:block;background-color:var(--white);border-radius:50%;height:30%;width:30%}.au-sec .icon a h2,.au-sec .icon a p{color:var(--white)!important}.five,.four,.one,.six,.three,.two{border-radius:30px;padding:10px;margin:15px}.one{background:linear-gradient(117deg,#adddf3,#adcbf3,#adf3e6)}.two{background:linear-gradient(117deg,#a1c567,#72c567,#c5ba67)}.three{background:linear-gradient(140deg,#5f97d4,#625fd4,#5fd2d4)}.four{background:linear-gradient(129deg,#ee5640,#eead40,#ee4081)}.five{background:linear-gradient(141deg,#ec7c78,#ecb678,#ec78ae)}.six{background-color:var(--primary)}.gradient-divider{height:4px;background:linear-gradient(to right,#adddf3 0,#adddf3 14.28%,#a1c567 14.28%,#a1c567 28.56%,#5f97d4 28.56%,#5f97d4 42.84%,#ee5640 42.84%,#ee5640 57.12%,#ea814c 57.12%,#ea814c 71.4%,#f2aa47 71.4%,#f2aa47 85.68%,#ec7c78 85.68%,#ec7c78 100%)}
    </style>