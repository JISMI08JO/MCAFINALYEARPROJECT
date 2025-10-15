<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 20px;
        }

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

        .submit-btn {
            display: block;
            width: 100%;
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }

        .submit-btn:hover {
            background-color: #45a049;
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
    </style>
</head>
<body>

<div class="content" id="ma-popupContent">
    <h4>Ongoing Project Details</h4>

    <!-- Start Form -->
    <?= form_open('Rcard/saveProjectDetails', ['id' => 'dynamic-form']); ?>
    <input type="hidden" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">
    <input type="hidden" id="Project_Id" name="Project_Id" value="<?= set_value('Project_Id', isset($Project_Id) ? $Project_Id : '') ?>">

    <!-- Project Image -->
    <div class="form-group">
        <label for="image">Project Image</label>
        <input type="file" id="image" name="image" accept="image/*" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('image'); ?></div>
    </div>

    <!-- YouTube Video Link -->
    <div class="form-group">
        <label for="youtube_link">YouTube Video Link</label>
        <input type="url" id="youtube_link" name="youtube_link" placeholder="Enter YouTube video link" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('youtube_link'); ?></div>
    </div>

    <!-- Project Details Link -->
    <div class="form-group">
        <label for="project_details_link">Project Details Link</label>
        <input type="url" id="project_details_link" name="project_details_link" placeholder="Enter project details link" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('project_details_link'); ?></div>
    </div>

    <!-- Project Title -->
    <div class="form-group">
        <label for="project_title">Project Title</label>
        <input type="text" id="project_title" name="project_title" placeholder="Enter project title" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('project_title'); ?></div>
    </div>

    <!-- Project Area -->
    <div class="form-group">
        <label for="project_area">Project Area</label>
        <input type="text" id="project_area" name="project_area" placeholder="Enter project area" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('project_area'); ?></div>
    </div>

    <!-- RERA Number -->
    <div class="form-group">
        <label for="rera_no">RERA Number</label>
        <input type="text" id="rera_no" name="rera_no" placeholder="Enter RERA number" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('rera_no'); ?></div>
    </div>

    <!-- Project Details Section -->
    <h5>Project Details</h5>
    <div class="form-group">
        <label for="project_type">Project Type</label>
        <input type="text" id="project_type" name="project_type" placeholder="Enter project type" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('project_type'); ?></div>
    </div>

    <div class="form-group">
        <label for="area">Area</label>
        <input type="text" id="area" name="area" placeholder="Enter area" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('area'); ?></div>
    </div>

    <div class="form-group">
        <label for="amount">Amount</label>
        <input type="number" id="amount" name="amount" placeholder="Enter amount" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('amount'); ?></div>
    </div>

    <div class="form-group">
        <label for="amenities">Amenities</label>
        <input type="text" id="amenities" name="amenities" placeholder="Enter amenities" required>
        <div class="field-error"><?= \Config\Services::validation()->getError('amenities'); ?></div>
    </div>

    <!-- Submit button -->
    <div class="modal-footer">
        <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span class="glyphicon glyphicon-remove"></span></button>
        <button type="submit" class="submit-btn-inner">Submit&nbsp;<span class="glyphicon glyphicon-ok"></span></button>
    </div>
    <?= form_close(); ?>
</div>

<!-- JavaScript to add/remove fields -->
<script>
    // Function to add a new text field
    function addField() {
        const container = document.getElementById('text-fields-container');

        // Create a new input container
        const inputContainer = document.createElement('div');
        inputContainer.classList.add('input-container');

        // Create the input element
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'fields[]';
        input.placeholder = 'Enter text';
        input.required = true;

        // Create the remove button
        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.classList.add('remove-btn');
        removeButton.textContent = 'Remove';
        removeButton.onclick = () => container.removeChild(inputContainer);

        // Append input and remove button to the container
        inputContainer.appendChild(input);
        inputContainer.appendChild(removeButton);

        // Add the new input container to the form
        container.appendChild(inputContainer);
    }
</script>

</body>
</html>
