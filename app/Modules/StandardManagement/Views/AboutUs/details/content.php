<style nonce=<?= NONCE ?> >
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
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
</button>
<div class="container-fluid">
    <div class="row event-details">
        <div class="col-sm-12">
            <?php if (!empty($about_details)) {  ?>
                <fieldset>
                    <legend>About Details</legend>
                    <hr>
                    <?php $counter = 1; // Start counting from 1 ?>
                    <?php foreach($about_details as $details) { ?> 
                    <div class="col-sm-6">
                        <!-- Display project details -->
                        
                        <div class="form-group col-sm-12">
                            <?php if (!empty($details['layout_name'])) { ?>
                                <label>Layout Name (<?= $counter ?>)</label>
                                <div><?= $details['layout_name'] ?>&nbsp;</div>
                                <hr>
                            <?php } ?>
                        </div>

                        <div class="form-group col-sm-12">
                            <?php if (!empty($details['title'])) { ?>
                                <label>Title (<?= $counter ?>)</label>
                                <div><?= $details['title'] ?>&nbsp;</div>
                                <hr>
                            <?php } ?>
                        </div>

                        <div class="form-group col-sm-12">
                            <?php if (!empty($details['Description'])) { ?>
                                <label>Description (<?= $counter ?>)</label>
                                <div><?= $details['Description'] ?>&nbsp;</div>
                                <hr>
                            <?php } ?>
                        </div>

                        <div class="form-group col-sm-12">
                            <?php if (!empty($details['features'])) { ?>
                                <label>Features (<?= $counter ?>)</label>
                                <div><?= $details['features'] ?>&nbsp;</div>
                                <hr>
                            <?php } ?>
                        </div>

                        <div class="form-group col-sm-12">
                            <?php if (!empty($details['vision_descp'])) { ?>
                                <label>Vision (<?= $counter ?>)</label>
                                <div><?= $details['vision_descp'] ?>&nbsp;</div>
                                <hr>
                            <?php } ?>
                        </div>
                            
                        <div class="form-group col-sm-12">
                            <?php if (!empty($details['mission_descp'])) { ?>
                                <label>Mission (<?= $counter ?>)</label>
                                <div><?= $details['mission_descp'] ?>&nbsp;</div>
                                <hr>
                            <?php } ?>
                        </div>

                        <div class="form-group col-sm-12">
                            <?php if (!empty($details['image'])) { ?>
                                <label>Image (<?= $counter ?>)</label>
                                <div>
                                    <img src="<?= base_url('/images/About_Us/' . $details['image']) ?>" alt="Image" style="width: 100%; height: auto;">
                                </div>
                                <hr>
                            <?php } ?>
                        </div>

                    </div>
                    <?php $counter++; // Increment counter after each set ?>
                    <?php } ?>
                    <hr>
                </fieldset>
            </div>
            </fieldset>
        <?php } else { ?>
            <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
        <?php } ?>
    </div>
</div>
</div>
