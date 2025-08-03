<?php
    include_once 'header.php';
    if(isset($_POST['add_category'])){
        $category = input($_POST['category_name']);
       $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

        $insert = "INSERT INTO blogcategory (category, status) VALUES ('$category', '1')";
        if (mysqli_query($conn, $insert)) {
            $_SESSION['type'] = 1;
            $_SESSION['message'] = "Category added successfully!";
        } else {
            $_SESSION['type'] = 0;
            $_SESSION['message'] = "Error adding tag: " . mysqli_error($conn);
        }

        header("Location: category.php");
        exit();
    }


    if(isset($_POST['updated_category'])){
        $category_id = $_POST['category_id'];
        $category = $_POST['category_name'];
        
        $query = "UPDATE blogcategory SET category='".$category."', status='1' WHERE id='".$category_id."'";
        mysqli_query($conn, $query);
        
        $_SESSION['type'] = 1;
        $_SESSION['message'] = "Category updated successfully";
        
    }

        if(isset($_GET['category_id']) && $_GET['category_id'] > 0){
        $query = "SELECT * FROM blogcategory WHERE id='".$_GET['category_id']."' LIMIT 1";
        $data = mysqli_query($conn, $query);
        if(mysqli_num_rows($data) > 0){
            $edit = mysqli_fetch_assoc($data);            
        }
    }

    if(isset($_GET['del_id']) && $_GET['del_id'] > 0){
        $query = "UPDATE blogcategory SET status='0' WHERE id='".$_GET['del_id']."'";
        mysqli_query($conn, $query);
        $_SESSION['type'] = 1;
        $_SESSION['message'] = "Category deleted successfully";
        header("Location: category.php"); exit();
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
                    <h5>Add Category</h5>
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
                                    <label>Category Name <span class="text-danger">*</span></label>
                                    <input type="text" name="category_name" class="form-control" value=" <?= isset($edit)?$edit['category']:'' ?>" required />
                                </div>
                            </div>
                           <div class="col-3">
                                <div class="form-group">
                                    <label>&nbsp;</label><br />
                                    <?php if(isset($edit)){ ?>
                                        <input type="hidden" name="category_id" value="<?= $edit['id'] ?>" />
                                        <button type="submit" name="updated_category" class="btn btn-warning">Update category</button>
                                    <?php } else { ?>
                                        <button type="submit" name="add_category" class="btn btn-success">Add category</button>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="user-list mt-5">
                    <h5>Categories</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Category Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $sql = "SELECT * FROM blogcategory WHERE status='1'";
                                    $data = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($data) > 0){
                                        $count = 1;
                                        while($row = mysqli_fetch_assoc($data)){
                                            ?>
                                            <tr>
                                                <td><?= $count ?></td>                                                                                                
                                                <td><?= $row['category'] ?></td>
                                                <td>
                                                    <a href="category.php?category_id=<?= $row['id'] ?>"><i class="fa-solid fa-pencil"></i> Edit</a> | 
                                                    <a href="category.php?del_id=<?= $row['id'] ?>"><i class="fa-solid fa-trash text-danger"></i> Delete</a>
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