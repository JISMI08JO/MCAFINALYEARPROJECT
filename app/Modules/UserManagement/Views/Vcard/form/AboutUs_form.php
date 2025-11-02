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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.tiny.cloud/1/847hxg1qvhgxwd0yhsum82h6mnkp5c3zgp7kjmyhw9a5u9vm/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<script>
$(document).ready(function() {
    // Initialize TinyMCE for the textarea with the id "description"
    tinymce.init({
        selector: '#description', 
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    });
});

function validateAndSubmit(formId, actionUrl) {
    var form = $(formId);
    
    // Append TinyMCE content for description field
    if (tinymce.get('description')) {
        form.find('textarea[name="description"]').val(tinymce.get('description').getContent());
    }

    $.ajax({
        type: "POST",
        url: actionUrl,
        data: form.serialize(),
        success: function(response) {
            if (response.success) {
                window.location.href = '<?= base_url('Vcard') ?>'; // Redirect on success
            } else {
                // Show validation errors dynamically if any
                if (response.errors && typeof response.errors === 'object') {
                    $('.field-error').empty(); 
                    for (const [key, value] of Object.entries(response.errors)) {
                        $(`#${key}`).closest('.form-group').find('.field-error').html(value);
                    }
                } else {
                    console.error('Validation errors not found in the response');
                }
            }
        }
    });
}
</script>


<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">About Us</h6>
        <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Vcard/saveAboutUs', 'id="project_form"'); ?>
        <input type="hidden" class="form-control" id="About_Id" name="About_Id"
            value="<?= set_value('id', isset($About_Id) ? $About_Id : '') ?>">
        <input type="hidden" class="form-control" id="id" name="id"
            value="<?= set_value('id', isset($id) ? $id : '') ?>">

        <!-- Title Field -->
        <div class="form-group">
            <label for="title">*Title</label>
            <input type="text" class="form-control" id="title" name="title"
                value="<?= set_value('title', isset($Title) ? $Title : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('title'); ?></div>
        </div>

        <!-- Description Field -->
        <div class="form-group">
            <label for="description">*Description</label>
            <textarea class="form-control" id="description" name="description"
                rows="4"><?= set_value('description', isset($Description) ? $Description : '') ?></textarea>
            <div class="field-error"><?= \Config\Services::validation()->getError('description'); ?></div>
        </div>

        <div class="modal-footer">
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">
                Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span>
            </button>
            <button class="submit-btn-inner" type="button"
                onclick="validateAndSubmit('#project_form', '<?= base_url('Vcard/saveAboutUs') ?>');">
                Submit&nbsp;<span class="glyphicon glyphicon-ok"></span>
            </button>
        </div>

        <?= form_close(); ?>
    </div>
</div>

