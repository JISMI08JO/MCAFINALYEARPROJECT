<!-- Add CSS styles -->
<style>
    .event-details .gmap-frame iframe {
        border: 0;
        width: 100%;
        height: 270px;
    }

    #sortable {
        list-style-type: none;
        width: 100%;
    }

    #sortable li {
        float: left;
        height: 300px;
        min-width: 24%;
    }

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

    .event-photo .ui-state-highlight {
        background-color: #c1c1c1;
        border: 1px solid #e8e8e8;
        width: 25%;
    }
</style>

<!-- HTML content -->
<div class="container-fluid">
    <div class="row event-details">
        <div class="col-sm-12">
            <?php if (!empty($user_details)) { ?>
                <fieldset>
                    <legend>Exhibitors Details</legend>
                    <hr>
                    <div class="col-sm-6">
                   <div class="form-group col-sm-12">
                            <label>Event Name</label>
                            <div><?= $user_details['fldName'] ?>&nbsp;</div>
                            <hr>
                        </div>
                        <div class="form-group col-sm-12">
                            <label>Contact Number</label>
                            <div><?= $user_details['fldPhone'] ?>&nbsp;</div>
                            <hr>
                        </div>
                        <div class="form-group col-sm-12">
                            <label>Member Type</label>
                            <?php
                            if($user_details['fldfPt']==1){ ?>
                                 <div>Member &nbsp;</div>
                            <?php }else{ ?>
                                <div>Guest &nbsp;</div>
                            <?php
                                } ?>
                            <hr>
                        </div>  
                        <?php 
                        if($user_details['fldfPt']==1){ ?>
                        <div class="form-group col-sm-12">
                            <label>IIID Number</label>
                            <div><?= $user_details['fldIIIDid'] ?>&nbsp;</div>
                            <hr>
                            </div> 
                          <?php }else{ ?>  
                      
                         <div class="form-group col-sm-12">
                            <label>Firm Name</label>
                            <div><?= $user_details['fldFirmName'] ?>&nbsp;</div>
                            <hr>
                        </div>
                        <div class="form-group col-sm-12">
                            <label>Approved By</label>
                            <div><?= $user_details['fldApprovedby'] ?>&nbsp;</div>
                            <hr>
                        </div>
                        <?php } ?>
                        <div class="form-group col-sm-12">
                            <label>Registered on</label>
                            <div><?= $user_details['fldRegOn'] ?>&nbsp;</div>
                            <hr>
                        </div>
                </fieldset>

            </div>
            </fieldset>
        <?php } else { ?>
            <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
        <?php } ?>
    </div>
</div>
</div>
