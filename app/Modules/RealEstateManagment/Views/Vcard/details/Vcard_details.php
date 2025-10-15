<style>
    .event-details .gmap-frame iframe{
        border: 0;
        width   : 100%;
        height: 270px;
    }
</style>
<div class="container-fluid">
<div class="row event-details">
<div class="col-sm-12">
    
<?php if(count($Details) > 0) { ?>
    <fieldset>
        <legend>Details</legend>
        <div class="col-sm-6">       
        <div class="form-group col-sm-12">
        <label>Name</label>
        <div><?=$Details['name']?>&nbsp;</div>
        <hr>
        </div>
        
        <div class="form-group col-sm-12">
        <label>Mobile Number</label>
        <div><?=$Details['phone']?>&nbsp;</div>
        <hr>
        </div>
        
        <div class="form-group col-sm-12">
        <label>Organization Name</label>
        <div><?=$Details['org_name']?>&nbsp;</div>
        <hr>
        </div>
        
        <div class="form-group col-sm-12">
        <label>Address</label>
        <div><?=$Details['address']?>&nbsp;</div>
        <hr>
        </div>
        
        <div class="form-group col-sm-12">
        <label>Designation</label>
        <div><?=$Details['designation']?>&nbsp;</div>
        <hr>
        </div>
        
        <div class="form-group col-sm-12">
        <label>Website</label>
        <div><?=$Details['website']?></div>
        <hr>
        </div>
  
      
        </div>
        
    </fieldset>
<?php } else { ?>
<div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
<?php } ?>
<!-- LIST ENDS --> 
 
    
</div>
    
</div>
</div>

<style>
#sortable { list-style-type: none; width: 100%; }
#sortable li {  float: left;  height: 300px; min-width:24%;}
.event-photo .col-md-3 {
    height: 300px;
    border-collapse: collapse;
}
.img-box {
    padding: 10px;
    border: 1px solid #e8e8e8;
    font-size: 14px;
}
.img-box img {
    height: 200px;
    width: 100%;
}
.event-photo .ui-sortable-placeholder {
    margin-left: 0 !important;
    display: inline-block;
}
.event-photo .ui-state-highlight
{
    background-color: #c1c1c1;
    border: 1px solid #e8e8e8;
    width: 25%;
}

</style>