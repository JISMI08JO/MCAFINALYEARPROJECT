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
<!--<script src="https://cdn.tiny.cloud/1/847hxg1qvhgxwd0yhsum82h6mnkp5c3zgp7kjmyhw9a5u9vm/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>-->

<!--<script>-->
    // Initialize TinyMCE for all textareas
<!--    tinymce.init({-->
<!--        selector: 'textarea',-->
<!--        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',-->
<!--        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',-->
<!--    });-->
<!--</script>-->
<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">Add About Us</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Rcard/saveAboutUs', 'id="project_form"'); ?>
        <input type="hidden" class="form-control" id="About_Id" name="About_Id" 
               value="<?= set_value('About_Id', isset($About_Id) ? $About_Id : '') ?>" />
        <input type="hidden" class="form-control" id="id" name="id" 
               value="<?= set_value('id', isset($id) ? $id : '') ?>" />

        <!-- Description Field -->
        <div class="form-group">
            <label for="description" class="required">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4"><?= set_value('description', isset($Description) ? $Description : '') ?></textarea>
            <div class="field-error"><?= \Config\Services::validation()->getError('description'); ?></div>
        </div>

        <!-- Established Year -->
        <div class="form-group">
            <label for="est_year">Established Year</label>
            <input type="text" class="form-control" id="est_year" name="est_year" 
                   value="<?= set_value('est_year', isset($est_year) ? $est_year : '') ?>" />
        </div>

        <!-- Esteemed Customers -->
        <div class="form-group">
            <label for="est_customers">Esteemed Customers</label>
            <input type="text" class="form-control" id="est_customers" name="est_customers" 
                   value="<?= set_value('est_customers', isset($est_customers) ? $est_customers : '') ?>" />
        </div>

        <!-- Completed Projects -->
        <div class="form-group">
            <label for="complete_projects">Completed Projects</label>
            <input type="number" class="form-control" id="complete_projects" name="complete_projects" 
                   value="<?= set_value('complete_projects', isset($complete_projects) ? $complete_projects : '') ?>" />
        </div>

        <!-- Area Constructed -->
        <div class="form-group">
            <label for="area_contructed">Area Constructed</label>
            <input type="text" class="form-control" id="area_contructed" name="area_contructed" 
                   value="<?= set_value('area_contructed', isset($area_contructed) ? $area_contructed : '') ?>" />
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
            <button class="submit-btn-inner" type="submit" onclick="postPopupForm('#project_form', '<?= base_url('Rcard/saveAboutUs') ?>');">Submit&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
        </div>
        <?= form_close(); ?>
    </div>
</div>
