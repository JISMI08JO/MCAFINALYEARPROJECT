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
                    <h3>Event Details</h3>
                    <hr>
                    <div class="col-sm-6">
                        <!-- Display project details -->
                        <!-- <php foreach ($user_details as $key => $value): ?>
                            <fieldset> -->

                        <div class="form-group col-sm-12">
                            <label>Event Name</label>
                            <div><?= $user_details['fldName'] ?>&nbsp;</div>
                            <hr>
                        </div>

                        <div class="form-group col-sm-12">
                            <label>Location</label>
                            <div><?= $user_details['fldLocation'] ?>&nbsp;</div>
                            <hr>
                        </div>
                     
                        <div class="form-group col-sm-12">
                            <label>description</label>
                            <div><?= $user_details['fldDescription'] ?>&nbsp;</div>
                            <hr>
                        </div>
                        <div class="form-group col-sm-12">
                            <label>Image</label><br>
                            <img src="<?=SAMPLEPATH.$user_details['fldImage'] ?>" style="height:100px;width:100px;"><br>
                            <hr>
                        </div> 
                     </div>
                     <div class="col-sm-6">
                        <div class="form-group col-sm-12">
                            <label>Start Date</label>
                            <div>
                                <?= date('d-m-Y', strtotime($user_details['fldStartDate'])) ?>&nbsp;
                            </div>
                            <hr>
                        </div>
                        <div class="form-group col-sm-12">
                            <label>End Date</label>
                            <div>
                                <?= date('d-m-Y', strtotime($user_details['fldEndDate'])) ?>&nbsp;
                            </div>
                            <hr>
                        </div>
                        <div class="form-group col-sm-12">
                            <label>Start Time</label>
                            <div>
                                <?= date('h:i A', strtotime($user_details['fldStartTime'])) ?>&nbsp;
                            </div>
                            <hr>
                        </div>
                        <div class="form-group col-sm-12">
                            <label>End Time</label>
                            <div>
                                <?= date('h:i A', strtotime($user_details['fldEndTime'])) ?>&nbsp;
                            </div>
                            <hr>
                        </div>

                        <div class="form-group col-sm-12">
                            <label>Max Participants</label>
                            <div><?= $user_details['fldMaxParticipants'] ?>&nbsp;</div>
                        </div>
                        </div><br>
                        <?php if (!empty($speaker_details)) { ?>
                            <h3>Speaker Details</h3><hr>
                                <?php 
                                $speakerNumber = 1; // Start numbering from 1
                                foreach($speaker_details as $sdetails){
                                    $time = $sdetails['fldSlot'];
                                    $formattedTime = date("h:i A", strtotime($time));
                                ?>
                                <div class="col-sm-6">
                                    <div class="form-group col-sm-12">
                                        <label><b>Speaker <?= $speakerNumber ?></b><br> Name</label> <!-- Add number for speaker -->
                                        <div><?= $sdetails['fldName'] ?>&nbsp;</div>
                                        <hr>
                                    </div>  

                                    <div class="form-group col-sm-12">
                                        <label>Speaker Image</label><br>
                                        <img src="<?=SAMPLEPATH.$sdetails['fldImage'] ?>" style="height:100px;width:100px;"><br>
                                        <hr>
                                    </div>  

                                    <div class="form-group col-sm-12">
                                        <label>Slot</label>
                                        <div><?= $formattedTime ?>&nbsp;</div>
                                        <hr>
                                    </div> 

                                    <div class="form-group col-sm-12">
                                        <label>Description</label>
                                        <div><?= $sdetails['fldDescription'] ?>&nbsp;</div>
                                    </div>  
                                </div><br><hr>
                                <?php 
                                    $speakerNumber++; // Increment number for the next speaker
                                } 
                            } ?>
                        <?php if (!empty($stall_details)) { ?>
                            <h3>Exhibitors Details</h3><hr>
                            <?php 
                            $exhibitorNumber = 1; // Start numbering from 1
                            foreach($stall_details as $details){ ?>
                                <div class="col-sm-6">
                                    <div class="form-group col-sm-12">
                                        <label><b>Exhibitor <?= $exhibitorNumber ?></b><br>Name</label> <!-- Add number -->
                                        <div><?= $details['fldName'] ?>&nbsp;</div>
                                        <hr>
                                    </div>  

                                    <div class="form-group col-sm-12">
                                        <label>Stall Number</label>
                                        <div><?= $details['fldStallno'] ?>&nbsp;</div>
                                        <hr>
                                    </div>  

                                    <div class="form-group col-sm-12">
                                        <label>Contact Number</label>
                                        <div><?= $details['fldContact'] ?>&nbsp;</div>
                                        <hr>
                                    </div>  
                                </div>
                            <?php 
                                $exhibitorNumber++; // Increment number for the next exhibitor
                            } ?>
                        <?php } ?>
            </fieldset>
        <?php } else { ?>
            <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
        <?php } ?>
    </div>
</div>
</div>
