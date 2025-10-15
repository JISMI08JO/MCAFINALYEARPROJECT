<style>
    .event-details .gmap-frame iframe{
        border: 0;
        width   : 100%;
        height: 270px;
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
.delete-btn {
    line-height: 14px;
    text-align: center;
    background: #fff;
    background-image: none;
    color: #43939e;
    font-weight: 400;
    border: #43939e solid 1px;
    padding: 12px 10px;
    width: auto;
    min-width: 100px;
    border-radius: 6px;
    margin-right: 0; /* Replace 'margin: right' with 'margin-right' */
}
.modal-footer {
    padding: 15px;
    text-align: left;
    border-top: 1px solid #e5e5e5;
}
</style>
<div class="container-fluid">
<div class="row event-details">
<div class="col-sm-12">

<div class="container-fluid">
    <div class="row event-details">
        <div class="col-sm-12">
            <?php if (count($Details) > 0) { ?>
                <fieldset>
                    <legend>Delete Details</legend>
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
                        <p style="color: red;">Once deleted, all the details associated with this record will be permanently removed from the database and cannot be recovered.</p>
                        <div class="modal-footer">
                        <button class="delete-btn" type="button" onclick="postPopupForm('#delete_form', '<?= base_url('Rcard/DeleteType/') ?><?=$Details['id']?>');">
                            Delete&nbsp;<span ></span>
                        </button>
                        </div>

                        <!-- Hidden Form -->
                        <form id="delete_form" method="POST">
                        <input type="hidden" name="id" value="<?=$Details['id']?>">
                        </form>

                    </div>
                </fieldset>
            <?php } else { ?>
                <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
            <?php } ?>
        </div>
    </div>
</div>
