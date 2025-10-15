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
        .cancel-btn {
            display: block;
            width: 100%;
            background-color: #f44336;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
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
        p {
            color: #43939e;
        }
    </style>
</head>
<body>
    <div class="content" id="ma-popupContent">
        <div class="modal-header">
            <h6 class="modal-title">Add Media Links</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <?= form_open('Rcard/saveSocialMedia', 'id="project_form"'); ?>
            <input type="hidden" class="form-control" id="Media_Id" name="Media_Id" value="<?= set_value('Media_Id', isset($Media_Id) ? $Media_Id : '') ?>">
            <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">

            <!-- Social Media Links Fields -->
            <div class="form-group">
                <label for="linkedin">LinkedIn</label>
                <input type="text" class="form-control" id="linkedin" name="linkedin" value="<?= set_value('linkedin', isset($linkedin) ? $linkedin : '') ?>">
                <p>Enter the link starting with https</p>
                <div class="field-error"><?= \Config\Services::validation()->getError('linkedin'); ?></div>
            </div>

            <div class="form-group">
                <label for="facebook">Facebook</label>
                <input type="text" class="form-control" id="facebook" name="facebook" value="<?= set_value('facebook', isset($facebook) ? $facebook : '') ?>">
                <p>Enter the link starting with https</p>
                <div class="field-error"><?= \Config\Services::validation()->getError('facebook'); ?></div>
            </div>

            <div class="form-group">
                <label for="youtube">YouTube</label>
                <input type="text" class="form-control" id="youtube" name="youtube" value="<?= set_value('youtube', isset($youtube) ? $youtube : '') ?>">
                <p>Enter the link starting with https</p>
                <div class="field-error"><?= \Config\Services::validation()->getError('youtube'); ?></div>
            </div>

            <div class="form-group">
                <label for="instagram">Instagram</label>
                <input type="text" class="form-control" id="instagram" name="instagram" value="<?= set_value('instagram', isset($instagram) ? $instagram : '') ?>">
                <p>Enter the link starting with https</p>
                <div class="field-error"><?= \Config\Services::validation()->getError('instagram'); ?></div>
            </div>

            <div class="form-group">
            <label for="location">Google Map Link</label>
            <input type="text" class="form-control" id="location" name="location" value="<?= set_value('location', isset($location) ? $location : '') ?>">
            <p>Enter the link starting with https</p>
            <div class="field-error"><?= \Config\Services::validation()->getError('location'); ?></div>
        </div>
            <!-- Submit and Cancel Buttons -->
            <div class="modal-footer">
            <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
            <button class="submit-btn-inner" type="submit">Submit&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
        </div>

            <?= form_close(); ?>
        </div>
    </div>
</body>
</html>
