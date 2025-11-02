<style>
    .content {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    h4 {
        margin-bottom: 20px;
        font-size: 22px;
        color: #333;
        text-align: center;
    }

    .field-error {
        color: red;
    }

    .required:after {
        content: " *";
        color: red;
    }

    .input-container {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .input-container input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    .input-container button {
        margin-left: 10px;
        padding: 10px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }

    .input-container .add-btn {
        background-color: #43939e;
        color: white;
    }

    .input-container .remove-btn {
        background-color: red;
        color: white;
    }



 
    /* Additional form styling */
    .form-group {
        margin-bottom: 15px;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .form-group label {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 5px;
        display: inline-block;
    }

    .form-group .field-error {
        font-size: 12px;
        margin-top: 5px;
    }

    .custom-width {
        width: 70%;
        display: inline-flex;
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
    .modal-header {
        padding: 8px;
        margin-top: -20px;
        margin-left: -20px;
        margin-right: -20px;
    }
</style>
<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">Upload</h6>
        <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Upload/saveUploadForm', ['id' => 'submitFormUpload', 'method' => 'post']); ?>
        <input type="hidden" id="id" name="id" value="<?= $images['id'] ?>" />

        <!-- First Image Upload (Logo) -->
        <?php
        $image1 = isset($images['logo']) && !empty($images['logo']) ? $images['logo'] : '';
        $img_file_name1 = empty($image1) ? IMGPATH . 'user.png' : IMGPATH . $image1;
        ?>
        <label for="logo">Logo Image:</label><br>
        <img id="sample_image1" src="<?= $img_file_name1 ?>" style="height:100px;width:100px;"><br>
        <input type="file" id="logo" name="logo" class="upload-input" accept="image/*" style="display:none" />
        <input type="hidden" id="fldFileHidden1" name="logo" value="<?= $image1 ?>" required>
        <img id="resp_icon1" style="display: none;" style="height:100px;width:100px;">
        <a href="#" data-btncsp="setimg" data-img="logo" data-sample="sample_image1" data-img2="fldFileHidden1"
            data-resp="resp_icon1">Change</a>
        <span id="spin_resp_icon1"></span>
        <div id="err_resp_icon1"></div>
        <div class="field-error"><?= \Config\Services::validation()->getError('logo'); ?></div>
        <br><br>

        <!-- Second Image Upload (Profile) -->
        <?php
        $image2 = isset($images['profile']) && !empty($images['profile']) ? $images['profile'] : '';
        $img_file_name2 = empty($image2) ? IMGPATH . 'user.png' : IMGPATH . $image2;
        ?>
        <label for="profile">Profile Image:</label><br>
        <img id="sample_image2" src="<?= $img_file_name2 ?>" style="height:100px;width:100px;"><br>
        <input type="file" id="profile" name="profile" class="upload-input" accept="image/*" style="display:none" />
        <input type="hidden" id="fldFileHidden2" name="profile" value="<?= $image2 ?>" required>
        <img id="resp_icon2" style="display: none;" style="height:100px;width:100px;">
        <a href="#" data-btncsp="setimg" data-img="profile" data-sample="sample_image2" data-img2="fldFileHidden2"
            data-resp="resp_icon2">Change</a>
        <span id="spin_resp_icon2"></span>
        <div id="err_resp_icon2"></div>
        <div class="field-error"><?= \Config\Services::validation()->getError('profile'); ?></div>
        <br><br>

           <!-- Background Image Upload (Profile) -->
        <?php
        $image3 = isset($images['background_img']) && !empty($images['background_img']) ? $images['background_img'] : '';
        $img_file_name3 = empty($image3) ? IMGPATH . 'user.png' : IMGPATH . $image3;
        ?>
        <label for="background_img">Background Image:</label><br>
        <img id="sample_image3" src="<?= $img_file_name3 ?>" style="height:100px;width:100px;"><br>
        <input type="file" id="background_img" name="background_img" class="upload-input" accept="image/*" style="display:none" />
        <input type="hidden" id="fldFileHidden3" name="background_img" value="<?= $image2 ?>" required>
        <img id="resp_icon3" style="display: none;" style="height:100px;width:100px;">
        <a href="#" data-btncsp="setimg" data-img="background_img" data-sample="sample_image3" data-img2="fldFileHidden3"
            data-resp="resp_icon3">Change</a>
        <span id="spin_resp_icon3"></span>
        <div id="err_resp_icon3"></div>
        <div class="field-error"><?= \Config\Services::validation()->getError('background_img'); ?></div>
        <br><br>

        <div class="form-group mb-3">
            <div class="formtype">Pick a Color<br>
                <div class="remark">
                    <i>Click the below to open the color picker and choose a color</i>
                </div>
                <input type="color" id="color" name="main_color" value="<?= $images['main_color'] ?>"
                    style=" height: 46px; width: 120px;">

            </div><br>
            <!-- Modal Footer with Buttons -->
            <div class="modal-footer">
                <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span
                        class="glyphicon glyphicon-remove"></span></button>

                <button class="submit-btn-inner btn btn-success" type="submit"
                    data-url="<?= base_url("Vcard/saveUploadForm") ?>" data-id="submitFormUpload"
                    data-btncsp="submitFormPopup">
                    Submit <span class="glyphicon glyphicon-ok"></span>
                </button>
            </div>

            <?= form_close() ?>

        </div>
    </div>
</div>


<script>
    $(document).ready(function () {
        // Click handler for form submission
        $(document).on("click", "[data-btncsp='submitFormPopup']", function (e) {
            e.preventDefault(); // Prevents default button action
            const url = $(this).data("url");
            const formId = $(this).data("id");
            submitFormUpload(formId, url);
        });
        $("[data-btncsp=setimg]").click(function (e) {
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

            fileInput.addEventListener('change', function () {
                var file = this.files[0];
                if (file) {
                    var formData = new FormData();
                    formData.append(fieldName, file);
                    // Include CSRF token in AJAX request

                    $('#' + 'spin_' + responseField).html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>');

                    $.ajax({
                        url: '<?= base_url('Vcard/saveUploadImage') ?>/' + fieldName,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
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
                            // Update CSRF token after successful submission

                        },
                        error: function (xhr, status, error) {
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
    function submitFormUpload(formId, url) {
        let popupForm = document.getElementById(formId);
        if (!popupForm || popupForm.tagName !== "FORM") {
            console.error("Form element not found or invalid ID:", formId);
            return;
        }

        let formData = new FormData(popupForm);

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                try {
                    response = JSON.parse(response);
                    if (response.code === 1 && response.redirectPath) {
                        window.location.href = response.redirectPath;
                    } else {
                        $('#ma-popupContent').html(response);
                        datePickerSupport();
                    }
                } catch (e) {
                    console.error("Error processing response:", e);
                    $('#ma-popupContent').html(response);
                    datePickerSupport();
                }
                // Update CSRF token after successful submission
            },
            error: function (error) {
                console.error("Error submitting form:", error);
            }
        });
    }


</script>