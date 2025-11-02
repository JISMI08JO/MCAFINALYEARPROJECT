
<!-- BREADCRUMB STARTS -->    
<div class="fullwidth">
    <ol class="breadcrumb">&nbsp;
        <?php 
            if(count($breadcrumb_links)>0)
            { 
                $link_cnt = 1;
        ?>
        <li class="breadcrumb-item">
            <a href="<?=  base_url().$breadcrumb_links["home"]."/"?>"><span class="glyphicon glyphicon-home"></span></a>
        </li>
<?php 
                foreach ($breadcrumb_links["links"] as $label => $link)
                { 
                    $active_link = ($link_cnt == count($breadcrumb_links)) ? "active" : "";
?>
        <li class="breadcrumb-item <?=$active_link?>">
                    <?=$link == '' ? $label : "<a href='".$link."'>".$label."</a>" ?>
        </li>
<?php 
                    $link_cnt++;
                } 
            } 
?>
    </ol>
</div>
<!-- BREADCRUMB ENDS -->   