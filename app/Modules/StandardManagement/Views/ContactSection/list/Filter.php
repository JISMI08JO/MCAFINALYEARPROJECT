<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<div class="container-fluid">
    <div class="operation-panel row">
        <div class="col-sm-4"></div>
        <div class="col-sm-4">
            <div class="">
                <form action="<?= base_url("StandardCard") ?>" method="get" class="form-inline w-100">
                    <div class="input-group w-100" style="width: 100%;">
                        <input type="text" class="form-control w-100" name="search" id="search_roles"
                            onblur="removeWhitespaces(this)" placeholder="Search Here!" value="<?= esc($search) ?>">
                        <span class="input-group-addon search-icon">
                            <i class="glyphicon glyphicon-search"></i>
                        </span>
                    </div>
                </form>
            </div>
            <!-- Display the searched value and remove button in the same line as "Add Project" button -->
            <br>
            <div class="flex-container">
                <span id="searched_value"></span>
                <button type="button" id="remove_criteria_button" class="btn btn-default"
                    onclick="removeSearchCriteria()" title="Remove Search Criteria" style="border: 1px solid #43939e;">
                    &#10006;
                </button>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="flex-container">
                <div>
                    <a class="submit-btn btn btn-info" href="<?= base_url('StandardCard') ?>" id="allButton"
                        style="font-size: larger;" onclick="hideSearchCriteria()">All</a>
                </div>

                <?php if (true): ?> <!-- Replace with your permission check -->
                    <a class="submit-btn" href="javascript:void(0);"
                        onclick="getPopupForm('<?= base_url('Standard/Form/') ?>');" data-toggle="modal"
                        data-target="#ud-popup"><i class="ms-1 fas fa-plus">&nbsp;&nbsp;</i>Add</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- pagination.php -->
</div>

<style>
    /* Existing CSS */
    .flex-container {
        display: flex;
        align-items: center;
    }

    #searched_value {
        margin-right: 10px;
        /* Adjust margin as needed */
    }

    /* New CSS to hide the remove button initially */
    #remove_criteria_button {
        display: none;
        color: red;
    }

    .input-group {
        display: flex;
        border: 1px solid #ccc;
        border-radius: 4px;

    }
</style>
<script>
    const searchIcon = document.querySelector('.search-icon');
    searchIcon.addEventListener('click', function () {
        document.querySelector('.form-inline').submit();
    });
</script>