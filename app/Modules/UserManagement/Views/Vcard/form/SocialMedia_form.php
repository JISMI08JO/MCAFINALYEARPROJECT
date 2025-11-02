<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Media</title>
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


        .cancel-btn:hover {
            background-color: #e53935;
        }

        .field-error {
            color: red;
        }

        .custom-width {
            width: 70%;
            display: inline-flex;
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
        .modal-header {
    padding: 8px;
    margin-top: -20px;
    margin-left: -20px;
    margin-right: -20px;
}
    </style>
</head>

<body>
    <div class="content" id="ma-popupContent">
        <div class="modal-header">
            <h6 class="modal-title">Add Links</h6>
            <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
            </button>
        </div>
        <div class="modal-body">
            <?= form_open('Vcard/saveSocialMedia', 'id="project_form"'); ?>
            <input type="hidden" class="form-control" id="Media_Id" name="Media_Id"
                value="<?= set_value('Media_Id', isset($Media_Id) ? $Media_Id : '') ?>">
            <input type="hidden" class="form-control" id="id" name="id"
                value="<?= set_value('id', isset($id) ? $id : '') ?>">

            <!-- Social Media Links Fields -->
            <div class="form-group">
            <label for="linkedin">LinkedIn</label>
            <input type="text" class="form-control" id="linkedin" name="linkedin"
                value="<?= set_value('linkedin', isset($linkedin) ? $linkedin : '') ?>">
            <small class="form-text text-muted">Please include https:// in the link.</small>
            <div class="field-error"><?= \Config\Services::validation()->getError('linkedin'); ?></div>
        </div>

        <div class="form-group">
            <label for="facebook">Facebook</label>
            <input type="text" class="form-control" id="facebook" name="facebook"
                value="<?= set_value('facebook', isset($facebook) ? $facebook : '') ?>">
            <small class="form-text text-muted">Please include https:// in the link.</small>
            <div class="field-error"><?= \Config\Services::validation()->getError('facebook'); ?></div>
        </div>

        <div class="form-group">
            <label for="youtube">YouTube</label>
            <input type="text" class="form-control" id="youtube" name="youtube"
                value="<?= set_value('youtube', isset($youtube) ? $youtube : '') ?>">
            <small class="form-text text-muted">Please include https:// in the link.</small>
            <div class="field-error"><?= \Config\Services::validation()->getError('youtube'); ?></div>
        </div>

        <div class="form-group">
            <label for="instagram">Instagram</label>
            <input type="text" class="form-control" id="instagram" name="instagram"
                value="<?= set_value('instagram', isset($instagram) ? $instagram : '') ?>">
            <small class="form-text text-muted">Please include https:// in the link.</small>
            <div class="field-error"><?= \Config\Services::validation()->getError('instagram'); ?></div>
        </div>

        <div class="form-group">
            <label for="maplink">Google Location</label>
            <input type="text" class="form-control" id="maplink" name="maplink"
                value="<?= set_value('maplink', isset($maplink) ? $maplink : '') ?>">
            <div class="field-error"><?= \Config\Services::validation()->getError('maplink'); ?></div>
        </div>

            <!-- Submit and Cancel Buttons -->
            <div class="modal-footer">
                <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span
                        class="glyphicon glyphicon-remove"></span></button>
                <button class="submit-btn-inner" type="submit">Submit&nbsp;<span
                        class="glyphicon glyphicon-ok"></span></button>
            </div>

            <?= form_close(); ?>
        </div>
    </div>
</body>

</html>