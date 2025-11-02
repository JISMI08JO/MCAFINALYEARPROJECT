<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<div class="container-fluid">
    <div class="operation-panel row">
        <div class="col-sm-4"></div>
        <div class="col-sm-4">
            <div class="input-group my-3">
                <input type="text" class="form-control" name="user_search_topic" id="user_search_topic"
                    placeholder="Search by User Name" value="<?= isset($user_search_topic) ? esc($user_search_topic) : '' ?>">
                <button class="btn btn-outline-secondary" type="button" id="search-addon" data-btncsp="setsearch" data-id="user_search_topic" data-url="<?= base_url('user/user_search_topic') ?>">
                    <i class="fas fa-search text-dark"></i>
                </button>
            </div>
            <!-- Display the searched value and remove button in the same line as "Add Project" button -->
            <br>
            <div class="flex-container">
                <span id="searched_value"></span>
                <button type="button" id="remove_criteria_button" class="btn btn-default remove" data-btncsp="setremove" title="Remove Search Criteria">
                    &#10006;
                </button>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="flex-container">
                 <div>
                    <a class="submit-btn btn btn-info"
                        href="<?= base_url('Email') ?>" id="allButton"
                        class="fs-3">Email</a>
                </div>

                <div>
                    <a class="submit-btn btn btn-info"
                        href="<?= base_url('User/user_search_by_all') ?>" id="allButton"
                        class="fs-3" data-btncsp="setcsp">All</a>
                </div>

                <?php if (true) : ?> <!-- Replace with your permission check -->
                    <a class="submit-btn" href="javascript:void(0);" data-btncsp="addproject" data-url="<?= base_url('User/form') ?>"
                         data-toggle="modal"
                        data-target="#ud-popup">Add Project <i class="ms-1 fas fa-plus"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
     <!-- pagination.php -->
</div>

<style nonce="<?=NONCE?>">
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
    
    .remove{
      border: 1px solid #43939e;  
    }
    
</style>
<script nonce=<?=NONCE?>>
 $(document).ready(function () {
    $("[data-btncsp=setcsp]").click(function () {
        hideSearchCriteria();
    });
       
    });
</script>
<script nonce=<?=NONCE?>>
 $(document).ready(function () {
    $("[data-btncsp=setsearch]").click(function () {
         var id= $(this).data("id");
        var url= $(this).data("url");
        searchSeminarsRecord(id,url);
    });
       
    });
</script>
<script nonce=<?=NONCE?>>
 $(document).ready(function () {
    $("[data-btncsp=setremove]").click(function () {
        removeSearchCriteria();
    });
       
    });
    
$(document).ready(function () {
$("[data-btncsp=addproject]").click(function () {
     var url= $(this).data("url")
    getPopupForm(url);
});
   
});
</script>