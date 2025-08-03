<?php
    include_once 'header.php';
    if(isset($_POST['create_user'])){
        $name = input($_POST['name']);
        $username = input($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $role = $_POST['role'];
        if($password == $confirm_password){
            $query = "INSERT INTO login SET name='".$name."', username='".$username."', password='".md5($password)."', role='".$role."', status='1'";
            mysqli_query($conn, $query);
            $_SESSION['type'] = 1;
            $_SESSION['message'] = "User created successfully";
        } else {
            $_SESSION['type'] = 2;
            $_SESSION['message'] = "Password not matched";
        }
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
                    <h5>Add User</h5>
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
                                    <label>Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required />
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label>Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control" required />
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label>Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" required />
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label>Confirm password <span class="text-danger">*</span></label>
                                    <input type="password" name="confirm_password" class="form-control" required />
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label>Role <span class="text-danger">*</span></label>
                                    <select name="role" class="form-control">
                                        <option value="1">Master</option>
                                        <option value="2">Author</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label>&nbsp;</label><br />
                                    <button type="submit" name="create_user" class="btn btn-success">Create user</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="user-list mt-5">
                    <h5>Manage User(s)</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>User id</th>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $sql = "SELECT * FROM login WHERE status='1'";
                                    $data = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($data) > 0){
                                        while($row = mysqli_fetch_assoc($data)){
                                            ?>
                                            <tr>
                                                <td><?= $row['user_id'] ?></td>
                                                <td><?= $row['name'] ?></td>
                                                <td><?= $row['username'] ?></td>
                                                <td><?= role($row['role']) ?></td>
                                                <td>
                                                    <a href=""><i class="fa-solid fa-pencil"></i> Edit</a> | 
                                                    <a href=""><i class="fa-solid fa-trash text-danger"></i> Delete</a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center">No record found</td></tr>';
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