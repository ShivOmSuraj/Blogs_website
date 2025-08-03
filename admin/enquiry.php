<?php
    include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-2 sidebar p-0">
            <?php include_once 'sidebar.php'; ?>
        </div>
        <div class="col-10">
            <div class="row">
            <div class="container col-12">

            <div class="user-list mt-5">
                    <h5>Manage Enquiries</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>User id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Enquiry</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $sql = "SELECT * FROM contactus WHERE enquiry!=' '";
                                    $data = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($data) > 0){
                                        while($row = mysqli_fetch_assoc($data)){
                                            ?>
                                            <tr>
                                                <td><?= $row['id'] ?></td>
                                                <td><?= $row['name'] ?></td>
                                                <td><?= $row['email'] ?></td>
                                                <td><?= $row['enquiry'] ?></td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="4" class="text-center">No record found</td></tr>';
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            </div>
        </div>
    </div>
</div>
<?php
    include_once 'footer.php';
?>