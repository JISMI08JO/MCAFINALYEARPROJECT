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
            <!-- <//?php if (!empty($user_details)) { ?> -->
                <fieldset>
                    <legend>Attendence Details</legend>
                    <div class="col-sm-6">
                        <!-- Display project details -->
                        <!-- <php foreach ($user_details as $key => $value): ?>
                            <fieldset> -->

                        <div class="form-group col-sm-12">
                            <label>IN Time</label>
                            <div>8.45 AM</div>
                            <hr>
                        </div>

                        <div class="form-group col-sm-12">
                            <label>OUT Time</label>
                            <div>3.00 PM</div>
                            <hr>
                        </div>
                     
                        <div class="form-group col-sm-12">
                            <label>Approved By</label>
                            <div>Anirudha Salve</div>
                            <hr>
                        </div>
                        
                </fieldset>

            </div>
        <!-- <//?//php } else { ?>
            <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
        <//?php } ?> -->
    </div>
            <div class="modal-footer">
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
        </div>
</div>
</div>
