<?php
    include_once 'header.php';

    if(isset($_POST['add_blog'])){        
        $title = input($_POST['title']);
        $description = input($_POST['description']);
        $tags = isset($_POST['tags'])?implode(",", $_POST['tags']):'';
        $category = isset($_POST['tags'])?implode(",",$_POST['category']):'';
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $max_file_size = 2 * 1024 * 1024;
        $upload_dir = '../uploads/';
        $upload_error = 0;
        $upload_path = "";
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
            $file_tmp_name = $_FILES['thumbnail']['tmp_name'];
            $file_name = $_FILES['thumbnail']['name'];
            $file_size = $_FILES['thumbnail']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!in_array($file_ext, $allowed_extensions)) {
                $err_msg = "Error: Only JPG, JPEG, PNG, and GIF files are allowed.";
                $upload_error = 1;
            }

            if ($file_size > $max_file_size) {
                $err_msg = "Error: File size must be less than " . ($max_file_size / 1024 / 1024) . "MB.";
                $upload_error = 1;
            }

            if($upload_error == 0){
                $new_file_name = uniqid('img_', true) . '.' . $file_ext;
                $upload_path = $upload_dir . $new_file_name;
            }

            move_uploaded_file($file_tmp_name, $upload_path);
        }

        $query = "INSERT INTO blog SET date='".date('Y-m-d')."', title='".$title."', description='".$description."', tags='".$tags."', category='".$category."', image='".$upload_path."', added_by='".$_SESSION['user_id']."', status='1' ";
        mysqli_query($conn, $query);
        $last_id = mysqli_insert_id($conn);
        if($last_id > 0){
            $_SESSION['type'] = 1;
            $_SESSION['message'] = "Blog Added successfully";
        } else {
            $_SESSION['type'] = 2;
           $_SESSION['message'] = "Blog not Added";
        }
    }


    
    if(isset($_POST['updated_blog'])){
        $blog_id = $_POST['blog_id'];
        $title = input($_POST['title']);
        $description = input($_POST['description']);
        $tags = isset($_POST['tags'])?implode(",", $_POST['tags']):'';
        $category = isset($_POST['tags'])?implode(",",$_POST['category']):'';
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $max_file_size = 2 * 1024 * 1024;
        $upload_dir = '../uploads/';
        $upload_error = 0;
        $upload_path = "";
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
            $file_tmp_name = $_FILES['thumbnail']['tmp_name'];
            $file_name = $_FILES['thumbnail']['name'];
            $file_size = $_FILES['thumbnail']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!in_array($file_ext, $allowed_extensions)) {
                $err_msg = "Error: Only JPG, JPEG, PNG, and GIF files are allowed.";
                $upload_error = 1;
            }

            if ($file_size > $max_file_size) {
                $err_msg = "Error: File size must be less than " . ($max_file_size / 1024 / 1024) . "MB.";
                $upload_error = 1;
            }

            if($upload_error == 0){
                $new_file_name = uniqid('img_', true) . '.' . $file_ext;
                $upload_path = $upload_dir . $new_file_name;
            }

            move_uploaded_file($file_tmp_name, $upload_path);
        }

        $append = "";
        if($upload_path != ""){
            $append = " , image='".$upload_path."' ";
        }

        $query = "UPDATE blog SET date='".date('Y-m-d')."', title='".$title."', description='".$description."', tags='".$tags."', category='".$category."', added_by='".$_SESSION['user_id']."', status='1' $append WHERE id='".$blog_id."'";
        mysqli_query($conn, $query);
        
        $_SESSION['type'] = 1;
        $_SESSION['message'] = "Blog updated successfully";
        
    }

    if(isset($_GET['blog_id']) && $_GET['blog_id'] > 0){
        $query = "SELECT * FROM blog WHERE id='".$_GET['blog_id']."' LIMIT 1";
        $data = mysqli_query($conn, $query);
        if(mysqli_num_rows($data) > 0){
            $edit = mysqli_fetch_assoc($data);            
        }
    }

    if(isset($_GET['del_id']) && $_GET['del_id'] > 0){
        $query = "UPDATE blog SET status='0' WHERE id='".$_GET['del_id']."'";
        mysqli_query($conn, $query);
        $_SESSION['type'] = 1;
        $_SESSION['message'] = "Blog deleted successfully";
        header("Location: blogs.php"); exit();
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
                    <h5><?= isset($edit)?'Update':'Add' ?> Blogs</h5>
                    <?php
                        if(isset($_SESSION['type']) && $_SESSION['type'] != ''){
                            ?>
                            <div class="alert alert-<?= $_SESSION['type']==1?'success':'danger' ?>"><?= $_SESSION['message'] ?></div>
                            <?php
                        }
                    ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label>Title<span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" value="<?= isset($edit)?$edit['title']:'' ?>" required />
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label>Thumbnail</label>
                                    <input type="file" name="thumbnail" id="thumbnail" class="form-control" />
                                    <?php if(isset($edit)){ ?>
                                        <img src="<?= $edit['image'] ?>" width="100" />
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea id="editor" name="description" class="form-control"><?= isset($edit)?$edit['description']:'' ?></textarea>
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label>Tags</label>
                                    <select name="tags[]" multiple class="form-control select2">                                       
                                        <?php
                                            $tags = get_tags();                                            
                                            foreach($tags as $tag){
                                                ?>
                                                <option <?= isset($edit)&&in_array($tag['id'], explode(",",$edit['tags']))?'selected':'' ?> value="<?= $tag['id'] ?>"><?= $tag['tags'] ?></option>
                                                <?php
                                            }
                                        ?>
                                    </select>                                    
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category[]" multiple class="form-control select2">                                        
                                        <?php
                                            $category = get_category();                                            
                                            foreach($category as $cat){
                                                ?>
                                                <option <?= isset($edit)&&in_array($cat['id'], explode(",",$edit['category']))?'selected':'' ?> value="<?= $cat['id'] ?>"><?= $cat['category'] ?></option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                    
                                </div>
                            </div>
                            
                            
                            <div class="col-3">
                                <div class="form-group">
                                    <label>&nbsp;</label><br />
                                    <?php if(isset($edit)){ ?>
                                        <input type="hidden" name="blog_id" value="<?= $edit['id'] ?>" />
                                        <button type="submit" name="updated_blog" class="btn btn-warning">Update Blog</button>
                                    <?php } else { ?>
                                        <button type="submit" name="add_blog" class="btn btn-success">Add Blog</button>
                                    <?php } ?>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
                <div class="user-list mt-5">
                    <h5>Manage Blog(s)</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>thumbnail</th>
                                    <th>title</th>                                                                        
                                    <th>tags</th>
                                    <th>category</th>
                                    <th>Author</th>
                                    <th>Date</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                            <tbody>
      
                                    <?php
                                        $append = "";
                                        if($_SESSION['role'] != 1){
                                            $append = " AND added_by='".$_SESSION['user_id']."' ";
                                        }
                                        $sql = "SELECT * FROM blog WHERE status='1' $append ORDER BY id DESC";
                                        $data = mysqli_query($conn, $sql);
                                        if(mysqli_num_rows($data) > 0){
                                            $count = 1;
                                            while($row = mysqli_fetch_assoc($data)){
                                                ?>
                                                <tr>
                                                    <td><?= $count ?></td>                                                                                                
                                                    <td><img src="<?= $row['image'] ?>" width="100" class="img-fluid" /></td>
                                                    <td><?= $row['title'] ?></td>
                                                    <td><?= $row['tags']>0?get_tags($row['tags']):'' ?></td>
                                                    <td><?= $row['category']>0?get_category($row['category']):'' ?></td>
                                                    <td><?= added_by($row['added_by']) ?></td>
                                                    <td><?= blog_date($row['created_at']) ?></td>
                                                    <td>
                                                        <a href="blogs.php?blog_id=<?= $row['id'] ?>"><i class="fa-solid fa-pencil"></i> Edit</a> | 
                                                        <a href="blogs.php?del_id=<?= $row['id'] ?>"><i class="fa-solid fa-trash text-danger"></i> Delete</a>
                                                    </td>
                                                </tr>
                                                <?php
                                                $count++;
                                            }
                                        } else {
                                            echo '<tr><td colspan="8" class="text-center">No record found</td></tr>';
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
<script>
  tinymce.init({
    selector: 'textarea#editor'
  });
</script>