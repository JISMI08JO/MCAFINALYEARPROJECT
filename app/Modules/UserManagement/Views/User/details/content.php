<!-- Add CSS styles -->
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
<div class="container-fluid">
    <div class="row event-details">
        <div class="col-sm-12">
            <?php if (!empty($user_details)) { ?>
                <fieldset>
                    <legend>User Details</legend>
                    <hr>
                    <div class="col-sm-6">
                        <!-- Display project details -->
                        <!-- <php foreach ($user_details as $key => $value): ?>
                            <fieldset> -->

                        <div class="form-group col-sm-12">
                            <label>User Name</label>
                            <div><?= $user_details['name'] ?>&nbsp;</div>
                            <hr>
                        </div>

                        <div class="form-group col-sm-12">
                            <label>Email</label>
                            <div><?= $user_details['email'] ?>&nbsp;</div>
                            <hr>
                        </div>

                        <div class="form-group col-sm-12">
                            <label>Type</label>
                            <div><?= $user_details['type'] ?>&nbsp;</div>
                            <hr>
                        </div>

                        <div class="form-group col-sm-12">
                            <label>Designation</label>
                            <div><?= $user_details['designation'] ?>&nbsp;</div>
                            <hr>
                        </div>

                        <div class="form-group col-sm-12">
                            <label>Date</label>
                            <div><?= $user_details['created_at'] ?>&nbsp;</div>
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
