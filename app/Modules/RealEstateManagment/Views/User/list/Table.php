<!--  LIST STARTS -->
<div class="list-table">
    <?php if (!empty($user_list)) { ?>
        <table class="table table-bordered" id="category_table">
            <thead>
                <tr>
                    <th>Sr.No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Designation</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $rec_index = 1;
                foreach ($user_list as $record) { ?>
                    <tr>
                        <td><?= $rec_index ?></td>
                        <td><a class="text-decoration-none" href="<?= base_url('User/user_details/' . $record['user_id']) ?>"><?= $record['name'] ?></a></td>
                        <td><?= $record['email'] ?></td>
                        <td><?= $record['type'] ?></td>
                        <td><?= $record['designation'] ?></td>
                        <td class="text-center""><?= date('d-m-Y', strtotime($record['created_at'])) ?></td>

                    </tr>
                    <?php $rec_index++;
                } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <div class="alert alert-warning text-center" role="alert">No Records to display here...!</div>
    <?php } ?>
</div>
   
<!-- LIST ENDS -->
