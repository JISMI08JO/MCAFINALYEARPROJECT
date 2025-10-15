<?php
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;
$queryEncrypt = new QueryEncrypt(); ?>
<div class="list-table">
    <?php if (!empty($client_list)) {
        ?>
        <table class="table table-bordered" id="category_table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 3%;">Sr.No.</th>
                    <th class="text-center" style="width: 3%;">Title </th>
                    <th class="text-center" style="width: 3%;">Address</th>
                    <th class="text-center" style="width: 3%;">Upload</th>
                    <th class="text-center" style="width: 3%;">Edit</th>
                    <th class="text-center" style="width: 3%;">Delete</th>


                </tr>
            </thead>
            <tbody>
                <?php
                $rec_index = 1;
                foreach ($client_list as $record) {
                    // array_print($client_list,true);
                    ?>

                    <td class="text-center"><?= $rec_index ?></td>
                    <!-- org name Column -->
                    <td class="text-center">
                        <?= $record['comp_title'] ?>
                        </a>
                    </td>
                    <td class="text-center">
                        <?= $record['comp_location'] ?>
                        </a>
                    </td>

                    <td class="text-center">
                        <a class="submit-btn add btn btn-primary1" href="#" data-btncsp="showFormPopup"
                            data-url="<?= base_url('imageUpload/' . $record['comp_id']) ?>" data-toggle="modal"
                            data-target="#ud-popup">
                            <i class="ms-1 fas fa-plus"></i>&nbsp;
                        </a>
                    </td>

                    <td class="text-center">
                        <a href="javascript:void(0);"
                            onclick="getPopupForm('<?= base_url('Completed/EditCompletedForm/' . $record['id'] . '/' . $record['comp_id']) ?>');"
                            data-toggle="modal" data-target="#ud-popup">
                            <i class="ms-1 fas fa-edit"></i>
                        </a>
                    </td>

                    <td class="text-center">
                        <a href="javascript:void(0);"
                            onclick="getPopupForm('<?= base_url('Completed/DeleteForm/' . $record['comp_id']) ?>');"
                            data-toggle="modal" data-target="#ud-popup">
                            <i class="ms-1 fas fa-trash-alt"></i>
                        </a>
                    </td>
                    </tr>
                    <?php
                    $rec_index++;
                } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
    <?php } ?>
</div>


<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function () {
            alert('Link copied to clipboard!');
        }, function (err) {
            console.error('Could not copy text: ', err);
        });
    }

    $(document).ready(function () {
        // Handle Upload addition modal
        $("[data-btncsp='showFormPopup']").click(function () {
            var url = $(this).data("url");
            getPopupForm(url); // Ensure getPopupForm function is defined
        });

        // Prevent the 'to_date' calendar from auto-opening
        $("#to_date").on("focus", function (event) {
            event.stopPropagation(); // Stop auto-opening
        });
    });
</script>
<!-- LIST ENDS -->