<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">Upload</h6>
        <button class="btn btn-primary close-btn" type="button" data-dismiss="modal">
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
        <div class="form-group mb-3">
            <div class="formtype">Pink a Color<br>
                <div class="remark">
                    <i>Click the below to open the color picker and choose a color</i>
                </div>
                <input type="color" id="color" name="main_color" value="#25D366" style=" height: 46px; width: 120px;">

            </div><br>
            <!-- Modal Footer with Buttons -->
            <div class="modal-footer">
                <button class="btn btn-primary" type="button" data-dismiss="modal">
                    Cancel <span class="glyphicon glyphicon-remove"></span>
                </button>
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