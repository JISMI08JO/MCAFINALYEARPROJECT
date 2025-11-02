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

    
.layout-radio {
        display: inline-block;
        margin-right: 15px;
        text-align: center;
    }
    .layout-radio img {
        width: 100px;
        height: 100px;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .layout-radio input:checked + img {
        border: 2px solid blue;
    }

    .image-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
    }

    .image-modal img {
        max-width: 80%;
        max-height: 80%;
    }

    .image-modal .close-btn {
        position: absolute;
        top: 10px;
        right: 20px;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }
</style>

<div class="content" id="ma-popupContent"> 
    <div class="modal-header">
        <h6 class="modal-title">Add Product & Services</h6>
         <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Standard/saveProductDetails', ['id' => 'project_form']); ?>
            <input type="hidden" class="form-control" id="Product_Id" name="Product_Id" value="<?= set_value('Product_Id', isset($Product_Id) ? $Product_Id : '') ?>">
            <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">
         
            <div class="form-group">
        <label for="layout">*Select Layout</label>
        <div id="layout-options">
            <?php
            // Define layout options in an array with image paths
            $layouts = [
                'Layout-1' => ['label' => 'Layout-1', 'image' => base_url('images/ps/layout-1.png')],
                'Layout-2' => ['label' => 'Layout-2', 'image' => base_url('images/ps/layout-2.png')],
                'Layout-3' => ['label' => 'Layout-3', 'image' => base_url('images/ps/layout-3.png')],
                'Layout-4' => ['label' => 'Layout-4', 'image' => base_url('images/ps/layout-4.png')],
                'Layout-5' => ['label' => 'Layout-5', 'image' => base_url('images/ps/layout-5.png')],
                'Layout-6' => ['label' => 'Layout-6', 'image' => base_url('images/ps/layout-6.png')],
                'Layout-7' => ['label' => 'Layout-7', 'image' => base_url('images/ps/layout-7.png')],
                'Layout-8' => ['label' => 'Layout-8', 'image' => base_url('images/ps/layout-8.png')],
                'Layout-9' => ['label' => 'Layout-9', 'image' => base_url('images/ps/layout-9.png')],
                'Layout-10' => ['label' => 'Layout-10', 'image' => base_url('images/ps/layout-10.png')],
            ];
            

$first = true; // Flag to identify the first layout
foreach ($layouts as $value => $layout) {
    $checked = $first ? 'checked' : ''; // Set checked only for the first layout
    $first = false; // Set flag to false after the first iteration
    echo "<div class=\"layout-radio\">"
        . "<input type=\"radio\" id=\"$value\" name=\"layout_no\" value=\"$value\" $checked onchange=\"toggleFields()\">"
        . "<label for=\"$value\">"
        . "<img src=\"{$layout['image']}\" alt=\"{$layout['label']}\" onclick=\"showImage('{$layout['image']}')\">"
        . "</label><br><label for=\"$value\">{$layout['label']}</label>"
        . "</div>";
}
?>
    </div>
</div>

<div class="form-group-container" id="field-group">
    <div class="form-group layout-field" id="title-field">
        <label for="title">*Title</label>
        <input type="text" class="form-control" id="title" name="title[]" value="">
        <div class="field-error">
            <?php if (isset($validation)) : ?>
                <?php foreach ($validation->getErrors() as $error): ?>
                    <p><?= esc($error) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

<div class="form-group layout-field" id="description-field">
    <label for="description">*Description</label>
    <input type="text" class="form-control" id="description" name="description[]" value="">
</div>

<div class="form-group layout-field" id="features-field">
    <label for="features">*Features</label>
    <small class="form-text text-muted" id="feature-line">(Add features separated by comma(,))</small>
    <input type="text" class="form-control" id="features" name="features[]" value="">
</div>
   
    <div class="form-group layout-field" id="product-image-field">
        <div id="image-fields" class="form-group">
            <label for="description">*Upload Image</label>
                <div class="form-group">
                    <input type="file" name="image[]" accept="image/*" />
                </div>
        </div>
    </div>
    <div class="form-group layout-field" id="icon-field">
        <div id="image-fields" class="form-group">
            <label for="description">*Upload icon</label>
                <div class="form-group">
                    <input type="file" name="icon[]" accept="image/*" />
                </div>
        </div>
    </div>
    </div>
        <div id="new-fields-container"></div>
                    <!-- Add More Button -->
                    <div style="text-align: right">
                    <a id="add-more-button">Add More</a>
        </div><br>
        <div class="modal-footer">
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
            <button class="submit-btn-inner" type="submit" onclick="postPopupForm('#project_form', '<?= base_url('Standard/saveProductDetails') ?>');">Submit&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
        </div>

        <?= form_close(); ?>
    </div>
</div>

<div id="imageModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
    <img id="modalImage" src="" alt="Preview" style="max-width:90%; max-height:90%;">
    <button onclick="closeImageModal()" style="position:absolute; top:10px; right:10px;">Close</button>
</div>

<script>
    function toggleFields() {
        // Get the selected layout value
        var layout = document.querySelector('input[name="layout_no"]:checked').value;

        // Hide all fields initially
        var fields = ['title-field', 'product-image-field', 'feature-line', 'description-field', 'features-field', 'icon-field'];
        fields.forEach(field => document.getElementById(field).style.display = 'none');

        // Define layout groups
        var layoutGroups = {
            'Layout-1': ['title-field', 'product-image-field', 'description-field'],
            'Layout-2': ['title-field', 'description-field'],
            'Layout-3': ['product-image-field', 'description-field'],
            'Layout-4': ['title-field', 'features-field', 'feature-line'],
            'Layout-5': ['icon-field', 'features-field'],
            'Layout-6': ['product-image-field', 'title-field', 'description-field'],
            'Layout-7': ['features-field'],
            'Layout-8': ['product-image-field', 'title-field', 'description-field'],
            'Layout-9': ['product-image-field', 'title-field', 'description-field'],
            'Layout-10': ['icon-field', 'features-field'],
        };

        // Show fields based on selected layout
        if (layoutGroups[layout]) {
            layoutGroups[layout].forEach(field => document.getElementById(field).style.display = 'block');
        }
    }

    document.getElementById('add-more-button').addEventListener('click', function () {
        var fieldGroupContainer = document.getElementById('field-group');
        var newFieldGroup = fieldGroupContainer.cloneNode(true);
        
        newFieldGroup.querySelectorAll('input, textarea').forEach(function (input) {
            if (input.type === 'file') {
                input.value = null; // Clear file input
            } else {
                input.value = '';
            }
        });

        var newFieldsContainer = document.getElementById('new-fields-container');
        
        newFieldsContainer.appendChild(newFieldGroup);
    });

    function showImage(imageSrc) {
        var modal = document.getElementById('imageModal');
        var modalImage = document.getElementById('modalImage');
        modalImage.src = imageSrc;
        modal.style.display = 'flex';
    }

    function closeImageModal() {
        document.getElementById('imageModal').style.display = 'none';
    }

    // Call the function initially to set default state (in case of default layout selection)
    document.addEventListener('DOMContentLoaded', function () {
        toggleFields();
    });
</script>
