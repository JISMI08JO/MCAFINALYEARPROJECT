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
        <h6 class="modal-title">Add Standard</h6> <!-- You can set a title here -->
         <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
    </div>
<div class="modal-body">
    <?= form_open('AboutUs/saveForm', ['id' => 'project_form', 'enctype' => 'multipart/form-data']); ?>
    <input type="hidden" class="form-control" id="About_Id" name="About_Id" value="<?= set_value('About_Id', isset($About_Id) ? $About_Id : '') ?>">
        <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">

    <!-- Layout Select Box -->
    <div class="form-group">
    <label for="layout">*Select Layout</label>
    <div id="layout-options">
        <?php
        // Define layout options in an array with image paths
        $layouts = [
            'layout-1' => ['label' => 'Layout-1', 'image' => base_url('images/au/layout-1.png')],
            'layout-2' => ['label' => 'Layout-2', 'image' => base_url('images/au/layout-2.png')],
            'layout-3' => ['label' => 'Layout-3', 'image' => base_url('images/au/layout-3.png')],
            'layout-4' => ['label' => 'Layout-4', 'image' => base_url('images/au/layout-4.png')],
            'layout-5' => ['label' => 'Layout-5', 'image' => base_url('images/au/layout-5.png')],
            'layout-6' => ['label' => 'Layout-6', 'image' => base_url('images/au/layout-6.png')],
            'layout-7' => ['label' => 'Layout-7', 'image' => base_url('images/au/layout-7.png')],
            'layout-8' => ['label' => 'Layout-8', 'image' => base_url('images/au/layout-8.png')],
            'layout-9' => ['label' => 'Layout-9', 'image' => base_url('images/au/layout-9.png')],
            'layout-10' => ['label' => 'Layout-10', 'image' => base_url('images/au/layout-10.png')],
        ];
        

$first = true; // Flag to identify the first layout
foreach ($layouts as $value => $layout) {
    $checked = $first ? 'checked' : ''; // Set checked only for the first layout
    $first = false; // Set flag to false after the first iteration
    echo "<div class=\"layout-radio\">
            <input type=\"radio\" id=\"$value\" name=\"layout_name\" value=\"$value\" $checked onchange=\"toggleFields()\">
            <label for=\"$value\">
                <img src=\"{$layout['image']}\" alt=\"{$layout['label']}\" onclick=\"showImage('{$layout['image']}')\">
            </label>
            <br>
            <label for=\"$value\">{$layout['label']}</label>
        </div>";
}
?>

    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="image-modal">
    <span class="close-btn" onclick="closeImageModal()">×</span>
    <img id="modalImage" src="" alt="Selected Layout">
</div>

<!-- Fields Container -->
<div class="form-group-container" id="field-group">
    <!-- Title Field -->
    <div class="form-group" id="title-field">
        <label for="title">*Title</label>
        <input type="text" class="form-control" id="title" name="title[]" value="">
        <div class="field-error"><?= \Config\Services::validation()->getError('title[]'); ?></div>
    </div>

    <!-- Description Field -->
    <div class="form-group" id="description-field">
        <label for="description">*Description</label>
        <textarea class="form-control" id="description" name="description[]" rows="4"></textarea>
        <div class="field-error"><?= \Config\Services::validation()->getError('description[]'); ?></div>
    </div>

    <!-- Image Field -->
    <div id="image-field" class="form-group">
        <label for="description">*Upload Image</label>
                <div class="form-group">
                    <input type="file" name="image[]" accept="image/*" />
                    <div class="field-error"><?= \Config\Services::validation()->getError('image[]'); ?></div>
                </div>
        </div>
    </div>

            <div id="new-fields-container"></div>
            
            <!-- Add More Button -->
            <div style="text-align: right" id="add-field" style="display:none;">
                <a id="add-more-button">Add More</a>
            </div><br>
            
            <!-- Features Field (visible for layout-1) -->
            <div class="form-group" id="features-field">
                <label for="features">*Features</label>
                <small class="form-text text-muted">(Add features separated by pipe('|'))</small>
                <textarea class="form-control" id="features" name="features" rows="4"></textarea>
                <div class="field-error"><?= \Config\Services::validation()->getError('features'); ?></div>
            </div>
            
            <!-- Vision Description Field (visible for layout-2) -->
            <div class="form-group" id="vision-field" style="display:none;">
                <label for="vision_descp">*Vision</label>
                <textarea class="form-control" id="vision_descp" name="vision_descp" rows="4"></textarea>
                <div class="field-error"><?= \Config\Services::validation()->getError('vision_descp'); ?></div>
            </div>
            
            <!-- Mission Description Field (visible for layout-2) -->
            <div class="form-group" id="mission-field" style="display:none;">
                <label for="mission_descp">*Mission</label>
                <textarea class="form-control" id="mission_descp" name="mission_descp" rows="4"></textarea>
                <div class="field-error"><?= \Config\Services::validation()->getError('mission_descp'); ?></div>
            </div>



<div class="modal-footer">
    <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
    <button class="submit-btn-inner" type="submit" onclick="postPopupForm('#project_form', '<?= base_url('AboutUs/saveForm') ?>');">Submit&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
</div>

        <?= form_close(); ?>
    </div>
</div>
<script>
    function toggleFields() {
    var layout = document.querySelector('input[name="layout_name"]:checked').value;

    // Hide all fields initially
    var fields = ['title-field', 'image-field', 'add-more-button', 'description-field', 'features-field', 'vision-field', 'mission-field'];
    fields.forEach(field => {
        var element = document.getElementById(field);
        if (element) {
            element.style.display = 'none';
        }
    });

    // Define layout groups
    var layoutGroups = {
        'layout-1': ['title-field', 'description-field', 'features-field', 'image-field', 'mission-field'],
        'layout-2': ['description-field', 'vision-field', 'mission-field'],
        'layout-3': ['description-field', 'image-field'],
        'layout-4': ['description-field'],
        'layout-5': ['title-field', 'description-field', 'image-field', 'add-more-button'], // Add fields for layout 5 without 'add-more-button'
        'layout-6': ['description-field', 'vision-field', 'mission-field', 'image-field'],
        'layout-7': ['description-field'],
        'layout-8': ['description-field'],
        'layout-9': ['description-field', 'vision-field', 'mission-field'],
        'layout-10': ['description-field', 'vision-field', 'mission-field'],
    };

    // Show fields based on selected layout
    if (layoutGroups[layout]) {
        layoutGroups[layout].forEach(field => {
            var element = document.getElementById(field);
            if (element) {
                element.style.display = 'block';
            }
        });
    }

    // Special handling for "Add More" button for Layout 5
    var addMoreButton = document.getElementById('add-field');
    if (layout === 'layout-5') {
        if (addMoreButton) {
            addMoreButton.style.display = 'block';
        }
    } else {
        if (addMoreButton) {
            addMoreButton.style.display = 'none';
        }
    }
}


    function showImage(imageSrc) {
        var modal = document.getElementById('imageModal');
        var modalImage = document.getElementById('modalImage');
        modalImage.src = imageSrc;
        modal.style.display = 'flex';
    }

    function closeImageModal() {
        document.getElementById('imageModal').style.display = 'none';
    }

    document.getElementById('add-more-button').addEventListener('click', function () {
        var fieldGroupContainer = document.getElementById('field-group');
        var newFieldGroup = fieldGroupContainer.cloneNode(true);
        var uniqueId = Date.now(); 

        newFieldGroup.querySelectorAll('input, textarea, img').forEach(function (element) {
            if (element.id) {
                element.id = element.id + '_' + uniqueId;
            }
            if (element.type === 'file') {
                element.value = '';
            } else {
                element.value = '';
            }
        });

        var newFieldsContainer = document.getElementById('new-fields-container');
        newFieldsContainer.appendChild(newFieldGroup);
    });

    toggleFields();

    document.addEventListener('change', function (event) {
    if (event.target.type === 'file' && event.target.classList.contains('form-control')) {
        var fileInput = event.target;
        var file = fileInput.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                // Find the corresponding img element in the same field group
                var img = fileInput.closest('.form-group').querySelector('img');
                if (img) {
                    img.src = e.target.result; // Set preview
                    img.style.display = 'block'; // Ensure visibility
                }
            };
            reader.readAsDataURL(file);
        }
    }
});

</script>

