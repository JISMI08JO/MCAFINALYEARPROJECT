<style>
    .field-error {
        color: red;
    }

    .custom-width {
        width: 70%;
        display: inline-flex;
    }

    .required:after {
        content: " *";
        color: red;
    }

    .role-item {
        padding: 5px 10px;
        border-radius: 5px;
        display: flex;
        align-items: center;
    }

    .role-item span {
        margin-right: 10px;
    }

    .role-item i {
        cursor: pointer;
    }

    .input-container {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .input-container label {
        margin-right: 10px;
    }

    .input-container input {
        flex: 1;
        margin-right: 10px;
    }

    .input-container i {
        cursor: pointer;
    }

    .selected-coordinators ul {
        list-style-type: none;
        padding-left: 0;
    }

    .selected-coordinators ul li {
        display: inline-block;
        background-color: #f1f1f1;
        margin-right: 5px;
        padding: 5px 10px;
        border-radius: 3px;
    }

    .remove-btn {
        background-color: #43939e;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        padding: 0 5px;
        margin-left: 5px;
    }
</style>
<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">Add Vcard</h6> <!-- You can set a title here -->
        <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Vcard/AddVcard', 'id="project_form"'); ?>
        <input type="hidden" class="form-control" id="id" name="id"
            value="<?= set_value('id', isset($id) ? $id : '') ?>">

        <div class="form-group">
            <label for="name">*Name</label>
            <input type="text" class="form-control" id="name" name="name"
                value="<?= set_value('name', isset($name) ? $name : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('name'); ?></div>
        </div>

        <div class="form-group">
            <label for="email">*Email</label>
            <input type="text" class="form-control" id="email" name="email"
                value="<?= set_value('email', isset($email) ? $email : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('email'); ?></div>
        </div>

        <div class="form-group">
            <label for="phone">*Mobile Number(WORK)</label>
            <input type="text" class="form-control" id="phone" name="phone"
                value="<?= set_value('phone', isset($phone) ? $phone : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('phone'); ?></div>
        </div>
        <div class="form-group">
            <label for="phone">*WhatsApp Number</label>
            <input type="text" class="form-control" id="WhatsApp_no" name="WhatsApp_no"
                value="<?= set_value('WhatsApp_no', isset($WhatsApp_no) ? $WhatsApp_no : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('WhatsApp_no'); ?></div>
        </div>
        <div class="form-group">
            <label for="org_name">*Organization Name</label>
            <input type="text" class="form-control" id="org_name" name="org_name"
                value="<?= set_value('org_name', isset($org_name) ? $org_name : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('org_name'); ?></div>
        </div>

        <div class="form-group">
            <label for="address">*Address</label>
            <input type="text" class="form-control" id="address" name="address"
                value="<?= set_value('address', isset($address) ? $address : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('address'); ?></div>
        </div>
         <div class="form-group">
           <label for="address">*Location/City (for Quick Transfer QR)</label>
            <input type="text" class="form-control" id="Location_City" name="Location_City"
                value="<?= set_value('Location_City', isset($Location_City) ? $Location_City : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('Location_City'); ?></div>
        </div>
        <div class="form-group">
            <label for="designation">*Designation</label>
            <input type="text" class="form-control" id="designation" name="designation"
                value="<?= set_value('designation', isset($designation) ? $designation : '') ?>">
        </div>

        <div class="form-group">
            <label for="website">Website URL</label>
            <input type="text" class="form-control" id="website" name="website"
                value="<?= set_value('website', isset($website) ? $website : '') ?>">
                <small class="form-text text-muted">Please include https:// in the link.</small>
            <div class="field-error"><?= \Config\Services::validation()->getError('website'); ?></div>
        </div>
        <div class="form-group">
            <label for="product_type">*Product Type</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" id="webBase" name="product_type" value="webBase"
                    <?= set_radio('product_type', 'webBase', isset($product_type) && $product_type == 'webBase'); ?>>
                <label class="form-check-label" for="webBase">Web Base</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" id="quickTransfer" name="product_type"
                    value="quickTransfer" <?= set_radio('product_type', 'quickTransfer', isset($product_type) && $product_type == 'quickTransfer'); ?>>
                <label class="form-check-label" for="quickTransfer">Quick Transfer</label>
            </div>
            <div class="field-error"><?= \Config\Services::validation()->getError('product_type'); ?></div>
        </div>

        <div class="form-group">
            <label for="website">Sector</label>
            <input type="text" class="form-control" id="sector" name="sector"
                value="<?= set_value('sector', isset($sector) ? $sector : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('sector'); ?></div>
        </div>
         <div class="form-group">
            <label for="domainpath">Domainpath</label>
            <input type="text" class="form-control" id="domainpath" name="domainpath" placeholder="e.g., https://example.com/" 
                value="<?= set_value('domainpath', isset($domainpath) ? $domainpath : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('domainpath'); ?></div>
        </div>
        <div class="form-group">
            <label for="rootpath">Rootpath</label>
            <input type="text" class="form-control" id="rootpath" name="rootpath" placeholder="e.g., /home1/imaginew/public_html/" 
                value="<?= set_value('rootpath', isset($rootpath) ? $rootpath : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('rootpath'); ?></div>
        </div>

        <div class="modal-footer">
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span
                    class="glyphicon glyphicon-remove"></span></button>
            <button class="submit-btn-inner" type="submit"
                onclick="postPopupForm('#project_form', '<?= base_url('Vcard/AddVcard') ?>');">Submit&nbsp;<span
                    class="glyphicon glyphicon-ok"></span></button>
        </div>

        <?= form_close(); ?>
    </div>
</div>