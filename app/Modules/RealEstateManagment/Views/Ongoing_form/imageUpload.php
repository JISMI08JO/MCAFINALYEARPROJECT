<style>
    .btn.btn-primarys {
        color: #fff;
        background-color: #43939e;
        border-color: #00737e;
        padding: 9px 15px;
    }
</style>
<div class="content" id="ma-popupContent">
    <div class="modal-header">
        <h6 class="modal-title">Upload</h6>
        <button class="btn btn-primary close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
    </div>
    <div class="modal-body">
        <?= form_open('Upload/saveFileForm', ['id' => 'submitFormUpload', 'method' => 'post']); ?>
        <input type="hidden" id="pro_id" name="pro_id" value="<?= $images['pro_id'] ?>" />
        <input type="hidden" id="id" name="id" value="<?= $images['id'] ?>" />
        <?php
        $image = set_value('image', isset($images['image']) ? $images['image'] : '');
        $img_file_name = empty($image) ? RE_IMGPATH . 'user.png' : RE_IMGPATH . $image;
        ?>
        <img id="sample_image" src="<?= $img_file_name ?>" style="height:100px;width:100px;"><br>
        <input type="file" id="image" name="image" class="upload-input" accept="image/*" style="display:none" />
        <input type="hidden" id="fldFileHidden1" name="image" value="<?= $image ?>" required>
        <img id="resp_icon" style="display: none;" style="height:100px;width:100px;">
        <a href="#" data-btncsp="setimg" data-img="image" data-sample="sample_image" data-img2="fldFileHidden1"
            data-resp="resp_icon">Change</a>
        <span id="spin_resp_icon"></span>
        <div id="err_resp_icon"></div>
        <div class="field-error"><?= \Config\Services::validation()->getError('image'); ?></div>

        <!-- Modal Footer with Buttons -->
        <div class="modal-footer">
            <button class="btn btn-primarys" type="button" data-dismiss="modal">
                Cancel <span class="glyphicon glyphicon-remove"></span>
            </button>
            <button class="submit-btn-inner btn btn-success" type="submit"
                data-url="<?= base_url("Upload/saveFileForm") ?>" data-id="submitFormUpload"
                data-btncsp="submitFormPopup">Submit <span class="glyphicon glyphicon-ok"></span></button>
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

                    $('#' + 'spin_' + responseField).html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>');

                    $.ajax({
                        url: '<?= base_url('Upload/saveForm') ?>/' + fieldName,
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