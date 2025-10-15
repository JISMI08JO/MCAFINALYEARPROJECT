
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
    </style>
</head>
<body>
    <div class="content" id="ma-popupContent">
        <div class="modal-header">
            <h6 class="modal-title">Add Why Us</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <?= form_open('Rcard/whyus', 'id="project_form"'); ?>
            <input type="hidden" class="form-control" id="whyus_id" name="whyus_id" value="<?= set_value('whyus_id', isset($whyus_id) ? $whyus_id : '') ?>">
            <input type="hidden" class="form-control" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">

            <!-- Social Media Links Fields -->
             <h6>Why Us</h6>
            <div class="form-group">
                <input type="text" class="form-control" id="whyus1" name="whyus1" value="<?= set_value('whyus1', isset($whyus1) ? $whyus1 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus1'); ?></div>
            </div>

            <div class="form-group">
                <input type="text" class="form-control" id="whyus2" name="whyus2" value="<?= set_value('whyus2', isset($whyus2) ? $whyus2 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus2'); ?></div>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" id="whyus3" name="whyus3" value="<?= set_value('whyus3', isset($whyus3) ? $whyus3 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus3'); ?></div>
            </div>

            <div class="form-group">
                <input type="text" class="form-control" id="whyus4" name="whyus4" value="<?= set_value('whyus4', isset($whyus4) ? $whyus4 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus4'); ?></div>
            </div>

            <div class="form-group">
                <input type="text" class="form-control" id="whyus5" name="whyus5" value="<?= set_value('whyus5', isset($whyus5) ? $whyus5 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus5'); ?></div>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" id="whyus6" name="whyus6" value="<?= set_value('whyus6', isset($whyus6) ? $whyus6 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus6'); ?></div>
            </div>
            <!-- 7 -->
            <div class="form-group">
                <input type="text" class="form-control" id="whyus7" name="whyus7" value="<?= set_value('whyus7', isset($whyus7) ? $whyus7 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus7'); ?></div>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" id="whyus8" name="whyus8" value="<?= set_value('whyus8', isset($whyus8) ? $whyus8 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus8'); ?></div>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" id="whyus9" name="whyus9" value="<?= set_value('whyus9', isset($whyus9) ? $whyus9 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus9'); ?></div>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" id="whyus10" name="whyus10" value="<?= set_value('whyus10', isset($whyus10) ? $whyus10 : '') ?>">
                <div class="field-error"><?= \Config\Services::validation()->getError('whyus10'); ?></div>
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
