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
    <h4>Completed Project Details</h4>

    <!-- Start Form -->
    <form action="your-backend-endpoint" method="POST" enctype="multipart/form-data" id="completed-project-form">

        <!-- Project Image -->
        <div class="form-group">
            <label for="image">Project Image</label>
            <input type="file" id="image" name="image" accept="image/*" required>
            <div class="field-error" id="image-error"></div>
        </div>

        <!-- Project Title -->
        <div class="form-group">
            <label for="project_title">Project Title</label>
            <input type="text" id="project_title" name="project_title" placeholder="Enter project title" required>
            <div class="field-error" id="project_title-error"></div>
        </div>

        <!-- Project Area -->
        <div class="form-group">
            <label for="project_area">Project Area</label>
            <input type="text" id="project_area" name="project_area" placeholder="Enter project area" required>
            <div class="field-error" id="project_area-error"></div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="submit-btn">Submit</button>
        <button type="button" class="cancel-btn" onclick="window.location.href='your-cancel-url';">Cancel</button>

    </form>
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
