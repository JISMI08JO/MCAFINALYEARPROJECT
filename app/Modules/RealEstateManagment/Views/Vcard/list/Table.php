<!--  LIST STARTS -->
<?php
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;
$queryEncrypt = new QueryEncrypt(); ?>
<div class="list-table">
    <?php if (!empty($client_list)) { ?>
        <table class="table table-bordered" id="category_table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 3%;">Sr.No.</th>
                    <th style="width: 5%;">
                        <a
                            href="<?= base_url('Rcard/?sort_by=name&sort_order=' . ($sort_by === 'name' && $sort_order === 'ASC' ? 'DESC' : 'ASC')) ?>">
                            Name
                            <?= $sort_by === 'name' ? ($sort_order === 'ASC' ? '▲' : '▼') : '' ?>
                        </a>
                    </th>
                    <th class="text-center" style="width: 3%;">Org Name</th>
                    <th class="text-center" style="width: 3%;">Upload</th>
                    <th class="text-center" style="width: 3%;">About Us</th>
                    <th class="text-center" style="width: 3%;">Why Us</th>
                    <th class="text-center" style="width: 3%;">Social Media</th>
                    <th class="text-center" style="width: 3%;">Ongoing Project</th>
                    <th class="text-center" style="width: 3%;">Complete Project</th>
                    <th class="text-center" style="width: 3%;">Edit</th>
                    <th class="text-center" style="width: 3%;">Delete</th>
                    <th class="text-center" style="width: 3%;">JSON Download</th>
                    <th class="text-center" style="width: 3%;">QT QR</th>
                    <th class="text-center" style="width: 3%;">Web QR</th>
                    <th class="text-center" style="width: 3%;">Copy Link</th>
                    <th class="text-center" style="width: 3%;">Open Link</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rec_index = 1;
                foreach ($client_list as $record) { ?>
                    <tr>
                        <td class="text-center"><?= $rec_index ?></td>
                        <td><a href="<?= base_url() . 'Rcard/Details/' . $record['id'] ?>"><?= $record['name'] ?></a></td>
                        <!-- org name Column -->
                        <td class="text-center">
                            <?= $record['org_name'] ?>
                            </a>
                        </td>
                        <!-- Upload Column -->
                        <td class="text-center">
                            <a href="#" data-btncsp="showFormPopup"
                                data-url="<?= base_url('Rcard/upload/' . $record['id']) ?>" data-toggle="modal"
                                data-target="#ud-popup">
                                <i class="ms-1 fas fa-plus"></i>&nbsp;
                            </a>
                        </td>

                        <!-- About Us Column -->
                        <td class="text-center">
                            <a href="#" data-btncsp="showFormPopup"
                                data-url="<?= base_url('Rcard/getAboutUs/' . $record['id']) ?>" data-toggle="modal"
                                data-target="#ud-popup">
                                <i class="ms-1 fas fa-plus"></i>&nbsp;
                            </a>
                        </td>

                        <!-- Why Us Column -->
                        <td class="text-center">
                            <a href="#" data-btncsp="showFormPopup"
                                data-url="<?= base_url('Rcard/getWhyUsForm/' . $record['id']) ?>" data-toggle="modal"
                                data-target="#ud-popup">
                                <i class="ms-1 fas fa-plus"></i>&nbsp;
                            </a>
                        </td>

                        <!-- Social Media Column -->
                        <td class="text-center">
                            <a  href="#" data-btncsp="showFormPopup"
                                data-url="<?= base_url('Rcard/socialMediaForm/' . $record['id']) ?>" data-toggle="modal"
                                data-target="#ud-popup">
                                <i class="ms-1 fas fa-plus"></i>&nbsp;
                            </a>
                        </td>
                        <td class="text-center">
                            <a  href="<?= base_url('Ongoing_projects/' . $record['id']) ?>" >
                                <i class="ms-1 fas fa-plus"></i>&nbsp;
                            </a>
                        </td>
                        <td class="text-center">
                            <a  href="<?= base_url('Completed_projects/' . $record['id']) ?>" >
                                <i class="ms-1 fas fa-plus"></i>&nbsp;
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="javascript:void(0);"
                                onclick="getPopupForm('<?= base_url('Rcard/EditForm/' . $queryEncrypt->encryptQuery($record['id'])) ?>');"
                                data-toggle="modal" data-target="#ud-popup">
                                <i class="ms-1 fas fa-edit"></i>
                            </a>
                        </td>
                        <!-- Delete section -->
                        <td class="text-center">
                            <a href="<?= base_url('Rcard/Delete/' . $record['id']) ?>" target="_self">
                                <i class="ms-1 fas fa-trash-alt"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('Rcard/download/' . $queryEncrypt->encryptQuery($record['id'])) ?>"
                                class="text-decoration-none">
                                <i class="ms-1 fas fa-download"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('Rcard/downloadqr/' . $queryEncrypt->encryptQuery($record['id'])) ?>"
                                class="text-decoration-none">
                                <i class="ms-1 fas fa-download"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('Rcard/downloadqrWeb/' . $queryEncrypt->encryptQuery($record['id'])) ?>"
                                class="text-decoration-none">
                                <i class="ms-1 fas fa-download"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            <?php if (!empty($record['webpage_link'])): ?>
                                <a href="javascript:void(0);" 
                                class="text-decoration-none ms-2" 
                                onclick="copyToClipboard('<?= $record['webpage_link'] ?>')">
                                    <i class="fas fa-copy"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">No Link</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if (!empty($record['webpage_link'])): ?>
                                <a href="<?= $record['webpage_link'] ?>" 
                                class="text-decoration-none" 
                                target="_blank" 
                                rel="noopener noreferrer">
                                <i class="ms-1 fas fa-external-link-alt"></i>

                                </a>
                            <?php else: ?>
                                <span class="text-muted">No Link</span>
                            <?php endif; ?>
                        </td>
                        <!-- <td class="text-center">
                            <a href="<//?= base_url('Vcard/generator/' . $queryEncrypt->encryptQuery($record['id'])) ?>"
                                class="text-decoration-none">
                                <i class="ms-1 fas fa-download"></i>
                            </a>
                        </td> -->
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
// Function to copy the link to clipboard
function copyToClipboard(link) {
        navigator.clipboard.writeText(link).then(() => {
            alert('Link copied to clipboard!');
        }).catch(err => {
            alert('Failed to copy the link.');
            console.error(err);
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