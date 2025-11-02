<!--  LIST STARTS -->
  <?php      
  use App\Modules\StandardManagement\Libraries\QueryEncrypt;
  $queryEncrypt = new  QueryEncrypt(); ?>
<div class="list-table">
    <?php if (!empty($client_list)) { ?>
        <table class="table table-bordered" id="category_table">
            <thead>
                <tr>
                     <th class="text-center" style="width: 3%;">  
                        <a href="<?= base_url('StandardCard') ?>"> 
                            Sr.No.
                        </a>
                    </th>
                    <th style="width: 5%;">
                        <a href="<?= base_url('StandardCard/?sort_by=name&sort_order=' . ($sort_by === 'name' && $sort_order === 'ASC' ? 'DESC' : 'ASC')) ?>">
                            Name 
                            <?= $sort_by === 'name' ? ($sort_order === 'ASC' ? '▲' : '▼') : '' ?>
                        </a>
                    </th>

                    <th class="text-center" style="width: 3%;">Upload</th>
                    <th class="text-center" style="width: 3%;">About Us</th>
                    <th class="text-center" style="width: 3%;">Product And Services</th>
                    <th class="text-center" style="width: 3%;">Edit</th>
                    <th class="text-center" style="width: 3%;">WB QR Download</th>
                    <th class="text-center" style="width: 3%;">QT QR Download</th>
                    <th class="text-center" style="width: 3%;">QT JSON</th>
                    <th class="text-center" style="width: 3%;">Generator</th>
                    <th class="text-center" style="width: 3%;">Delete</th>
                    <th class="text-center" style="width: 3%;">Copy Link</th>
                     <th class="text-center" style="width: 3%;">Download</th>
                </tr>
            </thead>
            <tbody>
                <?php $rec_index = 1;
                foreach ($client_list as $record) {
                     ?>
                    <tr>
                        <td class="text-center"><?= $rec_index ?></td>
                        <td><a href="<?=  base_url().'Standard/Details/'.$record['id']?>"><?=$record['name']?></a></td>
                        <!-- Upload Column -->
                <td class="text-center">
                        <a href="#" data-btncsp="showFormPopup" data-url="<?= base_url('Standard/upload/'.$record['id']) ?>" data-toggle="modal" data-target="#ud-popup">
                    <i class="ms-1 fas fa-plus"></i>&nbsp;
                </a>
                </td>

                <!-- About As Column -->
                <td class="text-center">
                    <a  href="#" data-btncsp="showFormPopup" data-url="<?= base_url('AboutUs/getAboutUs/'.$record['id']) ?>" data-toggle="modal" data-target="#ud-popup">
                        <i class="ms-1 fas fa-plus"></i>&nbsp;
                    </a>  
                </td>
                
                <!-- Product And Services Column -->
                <td class="text-center">
                        <a  href="#" data-btncsp="showFormPopup" data-url="<?= base_url('Standard/getProductForm/'.$record['id']) ?>" data-toggle="modal" data-target="#ud-popup">
                    <i class="ms-1 fas fa-plus"></i>&nbsp;
                </a>   
                </td>

                <!-- Social Media Column -->
                <!-- <td class="text-center">
                    < ?php if ($record['product_type'] === 'webBase'): ?>
                        <a class="submit-btn add btn btn-primary1" href="#" data-btncsp="showFormPopup" data-url="< ?= base_url('Standard/socialMediaForm/'.$record['id']) ?>" data-toggle="modal" data-target="#ud-popup">
                    <i class="ms-1 fas fa-plus"></i>&nbsp;
                </a>   
                    < ?php endif; ?>
                </td> -->
                        <!-- <td class="text-center"><//?= $record['website'] ?></td> -->
                        <td class="text-center">
                            <a  href="javascript:void(0);" onclick="getPopupForm('<?= base_url('Standard/EditForm/'.$queryEncrypt->encryptQuery($record['id'])) ?>');" data-toggle="modal" data-target="#ud-popup">
                                <i class="ms-1 fas fa-edit"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('Standard/downloadqr/'.$queryEncrypt->encryptQuery($record['id'])) ?>" class="text-decoration-none">
                                <i class="ms-1 fas fa-download"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('Standard/QT-QR/'.$queryEncrypt->encryptQuery($record['id'])) ?>" class="text-decoration-none">
                                <i class="ms-1 fas fa-download"></i>
                            </a>
                        </td>
                    
                        <td class="text-center">
                            <a href="<?= base_url('Standard/json/'.$queryEncrypt->encryptQuery($record['id'])) ?>" class="text-decoration-none">
                                <i class="ms-1 fas fa-download"></i>
                            </a>
                        </td>

                        <td class="text-center">
                            <a class="submit-btn" href="javascript:void(0);"
                            onclick="getPopupForm('<?= base_url('Standard/confirmation/'.$queryEncrypt->encryptQuery($record['id'])) ?>');" data-toggle="modal"
                            data-target="#ud-popup"><i class="ms-1 fas fa-download">&nbsp;&nbsp;</i>Generate</a>
                        </td>
                        <?php 
                            $filename = S_ROOTPATH . "standard/" . strtolower(str_replace(' ', '-', $record['org_name'])); 
                          
                            if(file_exists($filename)) { ?>
                                <td class="text-center">
                                    <a href="javascript:void(0);"
                                    onclick="getPopupForm('<?= htmlspecialchars(base_url('Standard/DeleteConfirmation/'.$queryEncrypt->encryptQuery($record['id']))) ?>');" 
                                    data-toggle="modal" data-target="#ud-popup">
                                        <i class="ms-1 fas fa-trash"></i>
                                    </a>
                                </td>
                            <?php } else { ?>
                                <td class="text-center" style="color: red; text-decoration: line-through !important;">
                                        DELETED
                                </td>
                            <?php } ?>
                            
                        <!--<td class="text-center">-->
                        <!--    <a href="< ?= base_url('standard/' . strtolower(str_replace(' ', '-', $record['org_name'])) . '/' . strtolower(str_replace(' ', '-', $record['name']))) ?>" onclick="copyToClipboard(this.href); return false;">-->
                        <!--    <i class="ms-1 fas fa-copy"></i>-->
                        <!--    </a>-->
                        <!--</td>-->
                        <td class="text-center">
                            <a href="<?= strtolower($record['domainpath'] . '/' . str_replace(' ', '-', $record['org_name']) . '/' . str_replace(' ', '-', $record['name'])) ?>" 
                               onclick="copyToClipboard(this.href); return false;">
                               <i class="ms-1 fas fa-copy"></i>
                            </a>
                        </td>

                         <?php 
                            $filename = S_ROOTPATH . "standard/" . strtolower(str_replace(' ', '-', $record['org_name'])); 
                          
                            if(file_exists($filename)) { ?>
                                <td class="text-center">
                                   <a href="<?= base_url('Standard/DownloadFile/' . $queryEncrypt->encryptQuery($record['id'])) ?>">
                                        <i class="ms-1 fas fa-download"></i> <!-- Font Awesome download icon -->
                                    </a>

                                </td>
                            <?php } else { ?>
                                <td class="text-center" style="color: red; text-decoration: line-through !important;">
                                        DOWNLOAD
                                </td>
                            <?php } ?>
                        

                    </tr>
                    <?php $rec_index++;
                } ?>
        </table>
    <?php } else { ?>
        <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
    <?php } ?>
</div>
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Link copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}

$(document).ready(function() {
        // Handle Upload addition modal
        $("[data-btncsp='showFormPopup']").click(function() {
            var url = $(this).data("url");
            getPopupForm(url); // Ensure getPopupForm function is defined
        });

        // Prevent the 'to_date' calendar from auto-opening
        $("#to_date").on("focus", function(event) {
            event.stopPropagation(); // Stop auto-opening
        });
    });
</script>  
<!-- LIST ENDS -->
