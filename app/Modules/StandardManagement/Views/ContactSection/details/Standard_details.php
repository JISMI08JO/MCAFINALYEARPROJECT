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
            <?php if (count($Details) > 0) { ?>
                <fieldset>
                    <legend>Details</legend>
                    <div class="row">
                        <!-- First Column -->
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Name</label>
                                <div><?= $Details['name'] ?>&nbsp;</div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>Contact No</label>
                                <div><?= $Details['phone'] ?>&nbsp;</div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>Organization Name</label>
                                <div><?= $Details['org_name'] ?>&nbsp;</div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <div><?= $Details['address'] ?>&nbsp;</div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>Designation</label>
                                <div><?= $Details['designation'] ?>&nbsp;</div>
                                <hr>
                            </div>
                        </div>

                        <!-- Second Column -->
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Website</label>
                                <div><?= $Details['website'] ?></div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>Youtube Link</label>
                                <div><?= $Details['youtube'] ?></div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>Instagram</label>
                                <div><?= $Details['instagram'] ?></div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>Facebook Link</label>
                                <div><?= $Details['facebook'] ?></div>
                                <hr>
                            </div>
                            <div class="form-group">
                                <label>LinkedIn Link</label>
                                <div><?= $Details['linkedin'] ?></div>
                                <hr>
                            </div>

                            <!-- Images Section -->
                            <?php if (!empty($Details['logo']) || !empty($Details['profile']) || !empty($Details['background_img_1'])) { ?>
                                <div class="form-group">
                                    <label>Images</label>
                                    <div class="image-row">
                                        <?php if (!empty($Details['logo'])) { ?>
                                            <div class="image-group">
                                                <span>Logo Image</span>
                                                <img src="<?= base_url('/images/' . $Details['logo']) ?>" alt="Logo Image" class="small-image">
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($Details['profile'])) { ?>
                                            <div class="image-group">
                                                <span>Profile Image</span>
                                                <img src="<?= base_url('/images/' . $Details['profile']) ?>" alt="Profile Image" class="small-image">
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($Details['background_img_1'])) { ?>
                                            <div class="image-group">
                                                <span>Background Image</span>
                                                <img src="<?= base_url('/images/' . $Details['background_img_1']) ?>" alt="Background Image" class="small-image">
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <hr>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </fieldset>
            <?php } else { ?>
                <div class="alert alert-warning text-center" role="alert">
                    No Records to display here...!
                </div>
            <?php } ?>
        </div>
    </div>
</div>


<style>
  .image-row {
        display: flex; /* Makes the container a flexbox */
        flex-wrap: nowrap; /* Ensures items stay in a single horizontal row */
        gap: 20px; /* Adds space between groups */
        overflow-x: auto; /* Enables horizontal scrolling if items overflow */
    }

    .image-group {
        display: flex;
        flex-direction: column; /* Stacks label and image vertically within a group */
        align-items: center; /* Centers the label and image horizontally */
        text-align: center; /* Ensures labels are centered */
    }

    .small-image {
        width: 150px; /* Set the desired width */
        height: 183px; /* Set the desired height */
        object-fit: cover; /* Ensures the image maintains aspect ratio while fitting */
        border: 1px solid #ccc; /* Optional: Add a border for aesthetics */
        border-radius: 5px; /* Optional: Add rounded corners */
        margin-top: 5px; /* Adds spacing between the label and the image */
    }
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