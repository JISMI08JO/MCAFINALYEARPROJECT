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

    .layout-radio input:checked+img {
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
        <?= form_open('Standard/AddStandard', 'id="project_form"'); ?>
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
            <div class="field-error"><?= \Config\Services::validation()->getError('designation'); ?></div>
        </div>

        <div class="form-group">
            <label for="website">Website URL</label>
            <input type="text" class="form-control" id="website" name="website"
                value="<?= set_value('website', isset($website) ? $website : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('website'); ?></div>
        </div>
        <div class="form-group">
            <label for="website">Sector</label>
            <input type="text" class="form-control" id="sector" name="sector"
                value="<?= set_value('sector', isset($sector) ? $sector : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('sector'); ?></div>
        </div>
        <div class="form-group">
            <label for="domainpath">Domainpath</label><br>
             <small class="form-text text-muted">Provide the full URL of your domain (e.g., https://example.com/).</small>
            <input type="text" class="form-control" id="domainpath" name="domainpath"
                value="<?= set_value('domainpath', isset($domainpath) ? $domainpath : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('domainpath'); ?></div>
        </div>
        <div class="form-group">
            <label for="rootpath">Rootpath</label><br>
            <small class="form-text text-muted">Specify the server's root path where your files are hosted (e.g., /home1/imaginew/public_html/).</small>
            <input type="text" class="form-control" id="rootpath" name="rootpath" 
                value="<?= set_value('rootpath', isset($rootpath) ? $rootpath : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('rootpath'); ?></div>
        </div>


        <div class="form-group">
            <?php if (empty($id)): ?>
                <div class="modal-body">
                    <?= form_open('Standard/saveProductDetails', ['id' => 'project_form']); ?>
                    <input type="hidden" class="form-control" id="Product_Id" name="Product_Id" value="<?= set_value('Product_Id', isset($Product_Id) ? $Product_Id : '') ?>">
                    <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">

                    <div class="form-group">
                        <label for="layout">*Select Layout</label>
                        <div id="layout-options">
                            <?php
                            $layouts = [
                                'Layout-1' => ['label' => 'Layout-1', 'image' => base_url('images/cd/layout-1.png')],
                                'Layout-2' => ['label' => 'Layout-2', 'image' => base_url('images/cd/layout-2.png')],
                                'Layout-3' => ['label' => 'Layout-3', 'image' => base_url('images/cd/layout-3.png')],
                                'Layout-4' => ['label' => 'Layout-4', 'image' => base_url('images/cd/layout-4.png')],
                                'Layout-5' => ['label' => 'Layout-5', 'image' => base_url('images/cd/layout-5.png')],
                                'Layout-6' => ['label' => 'Layout-6', 'image' => base_url('images/cd/layout-6.png')],
                                'Layout-7' => ['label' => 'Layout-7', 'image' => base_url('images/cd/layout-7.png')],
                                'Layout-8' => ['label' => 'Layout-8', 'image' => base_url('images/cd/layout-8.png')],
                                'Layout-9' => ['label' => 'Layout-9', 'image' => base_url('images/cd/layout-9.png')],
                                'Layout-10' => ['label' => 'Layout-10', 'image' => base_url('images/cd/layout-10.png')],
                            ];



                            $first = true; // Flag to identify the first layout
                            foreach ($layouts as $value => $layout) {
                                $checked = $first ? 'checked' : ''; // Mark the first layout as checked
                                $first = false; // Update the flag after the first iteration
                                echo "<div class=\"layout-radio\">"
                                    . "<input type=\"radio\" id=\"$value\" name=\"layout\" value=\"$value\" $checked onchange=\"toggleFields()\">"
                                    . "<label for=\"$value\">"
                                    . "<img src=\"{$layout['image']}\" alt=\"{$layout['label']}\" onclick=\"showImage('{$layout['image']}')\">"
                                    . "</label><br><label for=\"$value\">{$layout['label']}</label>"
                                    . "</div>";
                            }
                            ?>

                        </div>
                    </div>
                <?php endif; ?>

                <div class="form-group" id="background-upload-section">
                    <label for="background_img_1">Upload Background image</label><br>
                    <small class="form-text text-muted">
                        (Image must be in jpg, jpeg, or png format, with a maximum file size of 4KB)
                    </small>
                    <?php
                    $image = set_value('background_img_1', isset($background_img_1) ? $background_img_1 : '');
                    if (empty($image)) {
                        $img_file_name =  IMGPATH . 'user.png'; ?>
                        <img id="sample_image" src="<?= $img_file_name ?>" style="height:100px;width:100px;"><br>
                        <input type="file" id="background_img_1" value="" name="background_img_1" class="upload-input" accept="image/*" style="display:none" />
                        <input type="hidden" id="background_img_12" name="background_img_1" required>
                        <img id="resp_icon" style="display: none;" alt="Uploaded Image" style="height:100px;width:100px;">
                        <a href="#" data-btncsp="setimg" data-img="background_img_1" data-sample="sample_image" data-img2="background_img_12" data-resp="resp_icon">Change</a>
                        <span id="spin_resp_icon"></span>
                        <div id="err_resp_icon"></div>
                        <div class="field-error">
                        </div>
                        <div class="field-error"><?= \Config\Services::validation()->getError('background_img_1'); ?></div>
                    <?php } else {
                        $img_file_name =  IMGPATH . $image; ?>
                        <img id="sample_image1" src="<?= $img_file_name ?>" style="height:100px;width:100px;"><br>
                        <input type="file" id="background_img_1" value="" name="background_img_1" class="upload-input" accept="image/*" style="display:none" />
                        <input type="hidden" id="background_img_12" name="background_img_1" value="<?= set_value('background_img_1', isset($background_img_1) ? $background_img_1 : '') ?>">
                        <img id="resp_icon1" style="display: none;" alt="Uploaded Image" style="height:100px;width:100px;">
                        <a href="#" data-btncsp="setimg" data-img="background_img_1" data-sample="sample_image1" data-img2="background_img_12" data-resp="resp_icon1">Change</a>
                        <span id="spin_resp_icon1"></span>
                        <div id="err_resp_icon1"></div>
                        <div class="field-error">
                        </div>
                        <div class="field-error"><?= \Config\Services::validation()->getError('background_img_1'); ?></div>

                    <?php
                    } ?>
                </div>


                <div id="download-links-container">
                    <div class="form-group">
                        <label for="download_link">Download Link</label>
                        <?php
                        $downloadLinksArray = isset($download_link) ? explode('|', $download_link) : [''];
                        foreach ($downloadLinksArray as $index => $link):
                        ?>

                            <input type="text" class="form-control" id="download_link_<?= $index + 1 ?>" name="download_link[]"
                                value="<?= set_value('download_link[' . $index . ']', $link) ?>"><br>
                            <div class="field-error"><?= \Config\Services::validation()->getError('download_link[' . $index . ']'); ?></div>

                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (empty($id)) { ?>
                    <div style="text-align: right">
                        <a id="add-more-links">Add More</a>
                    </div>
                <?php } ?>

                <br>
                <div class="form-group">
                    <label for="facebook">Facebook Link</label>
                    <input type="text" class="form-control" id="facebook" name="facebook"
                        value="<?= set_value('facebook', isset($facebook) ? $facebook : '') ?>"><br>

                    <label for="linkedin">LinkedIn Link</label>
                    <input type="text" class="form-control" id="linkedin" name="linkedin"
                        value="<?= set_value('linkedin', isset($linkedin) ? $linkedin : '') ?>"><br>

                    <label for="youtube">YouTube Link</label>
                    <input type="text" class="form-control" id="youtube" name="youtube"
                        value="<?= set_value('youtube', isset($youtube) ? $youtube : '') ?>"><br>

                    <label for="instagram">Instagram Link</label>
                    <input type="text" class="form-control" id="instagram" name="instagram"
                        value="<?= set_value('instagram', isset($instagram) ? $instagram : '') ?>"><br>
                    
                      <label for="MAP_LINK">Google Link</label>
                    <input type="text" class="form-control" id="MAP_LINK" name="MAP_LINK"
                        value="<?= set_value('MAP_LINK', isset($MAP_LINK) ? $MAP_LINK : '') ?>"><br>

                    <div class="field-error"><?= \Config\Services::validation()->getError('facebook'); ?></div>
                </div>


                <div class="modal-footer">
                    <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span
                            class="glyphicon glyphicon-remove"></span></button>
                    <button class="submit-btn-inner" type="submit"
                        onclick="postPopupForm('#project_form', '<?= base_url('Standard/AddStandard') ?>');">Submit&nbsp;<span
                            class="glyphicon glyphicon-ok"></span></button>
                </div>

                <?= form_close(); ?>

                </div>
        </div>
        <div id="imageModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
            <img id="modalImage" src="" alt="Preview" style="max-width:90%; max-height:90%;">
            <button class="submit-btn-inner" type="button" onclick="closeImageModal()" style="position:absolute; top:750px; right:40px;">Cancel&nbsp;
            <span class="glyphicon glyphicon-remove"></span></button>
        </div>


        <script>
            let linkCounter = 1;

            document.getElementById('add-more-links').addEventListener('click', function() {
                linkCounter++;

                const container = document.getElementById('download-links-container');
                const newField = document.createElement('div');
                newField.className = 'form-group';
                newField.innerHTML = `
            <label for="download_link_${linkCounter}">Download Link ${linkCounter}</label>
            <input type="text" class="form-control" id="download_link_${linkCounter}" name="download_link[]">
            <div class="field-error"></div>
        `;
                container.appendChild(newField);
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
        </script>
        <script>
            function toggleFields() {
                // Layouts that require the background upload section
                const layoutsToShow = ['Layout-1', 'Layout-4', 'Layout-5', 'Layout-6', 'Layout-7', 'Layout-8', 'Layout-9', 'Layout-10'];

                // Get the selected layout
                const selectedLayout = document.querySelector('input[name="layout"]:checked').value;

                // Show or hide the background upload section based on the selected layout
                const backgroundUploadSection = document.getElementById('background-upload-section');
                if (layoutsToShow.includes(selectedLayout)) {
                    backgroundUploadSection.style.display = 'block';
                } else {
                    backgroundUploadSection.style.display = 'none';
                }
            }

            // Initialize visibility on page load
            document.addEventListener('DOMContentLoaded', toggleFields);
        </script>
        <script>
            $(document).ready(function() {
                $("[data-btncsp=setimg]").click(function(e) {
                    e.preventDefault();
                    var fieldName = $(this).data("img");
                    var defaultImage = $(this).data("sample");
                    var hiddenFieldName = $(this).data("img2");
                    var responseField = $(this).data("resp");
                    handleFileSelection(fieldName, defaultImage, hiddenFieldName, responseField);
                });
            });

            function handleFileSelection(fieldName, defaultImage, hiddenFieldName, responseField) {
                var fileInput = document.getElementById(fieldName);
                if (fileInput) {
                    fileInput.click();
                    fileInput.addEventListener('change', function() {
                        var file = this.files[0];
                        if (file) {
                            var formData = new FormData();
                            formData.append(fieldName, file);
                            $('#' + 'spin_' + responseField).html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>');
                            $.ajax({
                                url: '<?= base_url('Contact_section/SubmitImage/') ?>' + fieldName,
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    if (response.indexOf(',') !== -1) {
                                        var parts = response.split(',');
                                        var imagePath = parts[1].trim();
                                        var fileName = parts[0].trim();
                                        $('#' + hiddenFieldName).val(fileName);
                                        $('#' + defaultImage).hide();
                                        $('#' + responseField).attr('src', imagePath + fileName).show().css({
                                            'height': '100px',
                                            'width': '100px'
                                        });

                                        $('#' + 'spin_' + responseField).html('');
                                        $('#' + 'err' + '_' + responseField).html('').css('color', 'red');
                                    } else {
                                        $('#' + 'err' + '_' + responseField).html(response).css('color', 'red');
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error('File upload failed. Status:', status);
                                    $('#' + 'err' + '_' + responseField).html('File upload failed. ' + error).css('color', 'red');
                                }
                            });
                        }
                    });
                } else {
                    console.error('File input element with id "' + fieldName + '" not found.');
                }
            }
        </script>