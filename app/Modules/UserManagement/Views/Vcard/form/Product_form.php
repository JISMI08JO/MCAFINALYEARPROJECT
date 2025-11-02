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
</head>

<body>
    <div class="content" id="ma-popupContent">
        <div class="modal-header">
            <h6 class="modal-title">Product & Services</h6> <!-- You can set a title here -->
        <button class="btn btn-primary1 close-btn" type="button" data-dismiss="modal">
            <span class="glyphicon glyphicon-remove"></span>
        </button>
        </div>
        <div class="modal-body">
            <!-- Start Form -->
            <?= form_open('Vcard/saveProductDetails', ['id' => 'dynamic-form']); ?>
            <input type="hidden" id="id" name="id" value="<?= set_value('id', isset($id) ? $id : '') ?>">
            <input type="hidden" id="Product_Id" name="Product_Id"
                value="<?= set_value('Product_Id', isset($Product_Id) ? $Product_Id : '') ?>">

            <!-- Placeholder for dynamic text fields -->
            <div id="text-fields-container">
                <?php if (isset($products) && is_array($products)): ?>
                    <?php foreach ($products as $ps_detail): ?>
                        <?php
                        $product_id = isset($ps_detail['Product_Id']) ? $ps_detail['Product_Id'] : '';
                        $ps_list = isset($ps_detail['Product_Services']) ? $ps_detail['Product_Services'] : '';
                        ?>
                        <input type="hidden" name="ids[]" value="<?= $product_id ?>">
                        <div class="form-group">
                            <div class="formtype">
                                <!-- Editable field for Product_Services -->
                                <input type="text" name="ps_list[]" value="<?= set_value('ps_list[]', $ps_list) ?>"
                                    placeholder="Enter product/service" required>
                            </div>
                            <div class="field-error"><?= \Config\Services::validation()->getError('ps_list[]'); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Add new field button -->
                <div class="input-container">
                    <input type="text" name="fields[]" placeholder="Enter text" >
                    <button type="button" class="add-btn" onclick="addField()">Add</button>
                </div>
            </div>

            <!-- Submit button -->
            <div class="modal-footer">
                <button class="submit-btn-inner" type="button" onclick="$('#ma-popup').modal('hide');">Cancel&nbsp;<span
                        class="glyphicon glyphicon-remove"></span></button>
                <button type="submit" class="submit-btn-inner">Submit&nbsp;<span
                        class="glyphicon glyphicon-ok"></span></button>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</body>

</html>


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