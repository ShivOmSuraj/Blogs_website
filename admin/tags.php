<?php
    include_once 'header.php';

    if($_SESSION['role'] != 1){
        header('Location: dashboard.php'); die();
    }
    
    if (isset($_POST['add_tags']) && isset($_POST['tags_name'])) {
    $tags = input($_POST['tags_name']);
    
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

    $query = "INSERT INTO tags SET tags='".$tags."', status='".$status."'";

    mysqli_query($conn, $query);
        $last_id = mysqli_insert_id($conn);
        if($last_id > 0){
            $_SESSION['type'] = 1;
            $_SESSION['message'] = "Tag Added successfully";
        } else {
            $_SESSION['type'] = 2;
           $_SESSION['message'] = "Tag not Added";
        }

    header("Location: tags.php");
    exit();
}

if(isset($_POST['updated_tag'])){
        $tag_id = $_POST['tag_id'];
        $tags = $_POST['tags_name'];
        
        $query = "UPDATE tags SET tags='".$tags."', status='1' WHERE id='".$tag_id."'";
        mysqli_query($conn, $query);
        
        $_SESSION['type'] = 1;
        $_SESSION['message'] = "Tag updated successfully";
        
    }

        if(isset($_GET['tag_id']) && $_GET['tag_id'] > 0){
            $query = "SELECT * FROM tags WHERE id='".$_GET['tag_id']."' LIMIT 1";
            $data = mysqli_query($conn, $query);
            if(mysqli_num_rows($data) > 0){
                $edit = mysqli_fetch_assoc($data);            
            }
        }

    if(isset($_GET['del_id']) && $_GET['del_id'] > 0){
        $query = "UPDATE tags SET status='0' WHERE id='".$_GET['del_id']."'";
        mysqli_query($conn, $query);
        $_SESSION['type'] = 1;
        $_SESSION['message'] = "Tag deleted successfully";
        header("Location: tags.php"); exit();
    }




?>

<div class="container-fluid">
    <div class="row">
        <div class="col-2 sidebar p-0">
            <?php include_once 'sidebar.php'; ?>
        </div>
        <div class="col-10">
            <div class="page-content">
                <div class="add-user">
                    <h5>Add Tags</h5>
                    <?php
                        if(isset($_SESSION['type']) && $_SESSION['type'] != ''){
                            ?>
                            <div class="alert alert-<?= $_SESSION['type']==1?'success':'danger' ?>"><?= $_SESSION['message'] ?></div>
                            <?php
                        }
                    ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-3">
                                <div class="form-group">
                                    <label>Tags Name <span class="text-danger">*</span></label>
                                    <input type="text" name="tags_name" class="form-control" value=" <?= isset($edit)?$edit['tags']:'' ?>" required />
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label>&nbsp;</label><br />
                                    <?php if(isset($edit)){ ?>
                                        <input type="hidden" name="tag_id" value="<?= $edit['id'] ?>" />
                                        <button type="submit" name="updated_tag" class="btn btn-warning">Update Tag</button>
                                    <?php } else { ?>
                                        <button type="submit" name="add_tags" class="btn btn-success">Add Tag</button>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="user-list mt-5">
                    <h5>Tags</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>User id</th>
                                    <th>Tag Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $sql = "SELECT * FROM tags WHERE status='1'";
                                    $data = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($data) > 0){
                                        $count = 1;
                                        while($row = mysqli_fetch_assoc($data)){
                                            ?>
                                            <tr>
                                                <td><?= $count ?></td>                                                                                                
                                                <td><?= $row['tags'] ?></td>
                                                <td>
                                                    <a href="tags.php?tag_id=<?= $row['id'] ?>"><i class="fa-solid fa-pencil"></i> Edit</a> | 
                                                    <a href="tags.php?del_id=<?= $row['id'] ?>"><i class="fa-solid fa-trash text-danger"></i> Delete</a>
                                                </td>
                                            </tr>
                                            <?php
                                            $count++;
                                        }
                                    } else {
                                        echo '<tr><td colspan="3" class="text-center">No record found</td></tr>';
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
<?php
    include_once 'footer.php';
?>